FROM rust:1.94-slim-trixie AS prebuild

RUN apt-get update && apt-get install -y pkg-config libssl-dev

RUN cargo install --locked sqlx-cli --no-default-features --features native-tls,mysql,postgres

FROM alpine/git AS preprocess

COPY .gi[t] /.git

RUN cd / && git rev-parse --short HEAD > /HEAD; exit 0

# BASE image
# ----BEGIN----
FROM php:8.5-apache AS hashtopolis-server-base

# Enable possible build args for injecting user commands
ARG CONTAINER_USER_CMD_PRE
ARG CONTAINER_USER_CMD_POST

# Avoid warnings by switching to noninteractive
ENV DEBIAN_FRONTEND=noninteractive
ENV NODE_OPTIONS='--use-openssl-ca'

# Set default hashtopolis env
ENV HASHTOPOLIS_DOCUMENT_ROOT=/var/www/html/src
ENV HASHTOPOLIS_PATH=/usr/local/share/hashtopolis
ENV HASHTOPOLIS_FILES_PATH=${HASHTOPOLIS_PATH}/files
ENV HASHTOPOLIS_IMPORT_PATH=${HASHTOPOLIS_PATH}/import
ENV HASHTOPOLIS_LOG_PATH=${HASHTOPOLIS_PATH}/log
ENV HASHTOPOLIS_CONFIG_PATH=${HASHTOPOLIS_PATH}/config
ENV HASHTOPOLIS_BINARIES_PATH=${HASHTOPOLIS_PATH}/binaries
ENV HASHTOPOLIS_CRACKERS_PATH=${HASHTOPOLIS_PATH}/crackers
ENV HASHTOPOLIS_TUS_PATH=/var/tmp/tus
ENV HASHTOPOLIS_TEMP_UPLOADS_PATH=${HASHTOPOLIS_TUS_PATH}/uploads
ENV HASHTOPOLIS_TEMP_META_PATH=${HASHTOPOLIS_TUS_PATH}/meta

# Add support for TLS inspection corporate setups, see .env.sample for details
ENV NODE_EXTRA_CA_CERTS=/etc/ssl/certs/ca-certificates.crt 

# Check for and run optional user-supplied command to enable (advanced) customizations of the container
RUN if [ -n "${CONTAINER_USER_CMD_PRE}" ]; then echo "${CONTAINER_USER_CMD_PRE}" | sh ; fi

# Configure apt and install packages
RUN apt-get update \
    && apt-get -y install --no-install-recommends apt-utils zip unzip nano ncdu gettext-base 2>&1 \
    \
    # Install git, procps, lsb-release (useful for CLI installs) \
    && apt-get -y install git iproute2 procps lsb-release \
    # 7z is needed to unpack cracker binary archives for the background scan \
    && apt-get -y install p7zip-full \
    # b3sum computes the BLAKE3 checksums of files in the background job runner \
    && apt-get -y install b3sum \
    && apt-get -y install mariadb-client postgresql-client libpq-dev \
    && apt-get -y install libpng-dev \
    && apt-get -y install ssmtp \
    && rm -f /etc/ssmtp/ssmtp.conf \
    \
    # Install extensions (optional)
    && docker-php-ext-install pdo_mysql pgsql pdo_pgsql gd bcmath \
    \
    # Install Composer
    && curl -sS https://getcomposer.org/installer | php \
    && mv composer.phar /usr/local/bin/composer \
    # Enable URL rewriting using .htaccess
    && a2enmod rewrite \
    # Enable headers
    && a2enmod headers \
    # Clean Up
    && apt-get autoremove -y \
    && apt-get clean -y \
    && rm -rf /var/lib/apt/lists/*

# Install Pie, Xz and Zstd
# PIE queries api.github.com to fetch the extension sources. Without a token,
# the anonymous rate limit is shared between all workloads on the runner IP
# and regularly exhausted on CI hosts, failing the build. The optional
# composer_auth build secret (a COMPOSER_AUTH JSON with a github-oauth token,
# passed with: docker build --secret id=composer_auth,env=COMPOSER_AUTH) makes
# PIE authenticate with a per-repository limit instead. Local builds without
# the secret fall back to anonymous access.
RUN --mount=type=secret,id=composer_auth \
    install_pie_ext() { \
      for i in 1 2 3; do \
        if pie install "$1"; then return 0; fi; \
        echo "pie install $1 failed (attempt $i/3), retrying in 15s..." >&2; \
        sleep 15; \
      done; \
      return 1; \
    }; \
    if [ -s /run/secrets/composer_auth ]; then \
      export COMPOSER_AUTH="$(cat /run/secrets/composer_auth)"; \
    fi; \
    apt-get update \
    && apt-get install -y --no-install-recommends liblzma-dev libzstd-dev \
    && curl -fL --retry 3 --output /tmp/pie.phar https://github.com/php/pie/releases/download/1.4.8/pie.phar \
    && echo "ef9f19c2698334aa8ce8fc458c8cf2a31a2fd6a29230216dbde3422343cf952d  /tmp/pie.phar" | sha256sum -c - \
    && chmod +x /tmp/pie.phar \
    && mv /tmp/pie.phar /usr/local/bin/pie \
    && install_pie_ext codemasher/php-ext-xz:1.2.2 \
    && install_pie_ext kjdev/zstd:0.19.1 \
    && apt-get purge -y liblzma-dev libzstd-dev \
    && rm -rf /var/lib/apt/lists/*

RUN sed -i 's/KeepAliveTimeout 5/KeepAliveTimeout 10/' /etc/apache2/apache2.conf
RUN echo "ServerTokens Prod" >> /etc/apache2/apache2.conf \
    && echo "ServerSignature Off" >> /etc/apache2/apache2.conf


RUN mkdir -p \
    ${HASHTOPOLIS_DOCUMENT_ROOT} \
    ${HASHTOPOLIS_DOCUMENT_ROOT}/../../.git/ \
    ${HASHTOPOLIS_PATH} \
    ${HASHTOPOLIS_FILES_PATH} \
    ${HASHTOPOLIS_IMPORT_PATH} \
    ${HASHTOPOLIS_LOG_PATH} \
    ${HASHTOPOLIS_CONFIG_PATH} \
    ${HASHTOPOLIS_BINARIES_PATH} \
    ${HASHTOPOLIS_CRACKERS_PATH} \
    ${HASHTOPOLIS_TUS_PATH} \
    ${HASHTOPOLIS_TEMP_UPLOADS_PATH} \
    ${HASHTOPOLIS_TEMP_META_PATH} \
    && chown -R www-data:www-data \
    ${HASHTOPOLIS_PATH} \
    ${HASHTOPOLIS_TUS_PATH} \
    && chmod -R g+w \
    ${HASHTOPOLIS_PATH} \
    ${HASHTOPOLIS_TUS_PATH}

COPY --from=prebuild /usr/local/cargo/bin/sqlx /usr/bin/

COPY --from=preprocess /HEA[D] ${HASHTOPOLIS_DOCUMENT_ROOT}/../.git/

# Install composer
COPY composer.json composer.lock ${HASHTOPOLIS_DOCUMENT_ROOT}/../
RUN composer install --working-dir=${HASHTOPOLIS_DOCUMENT_ROOT}/..

ENV DEBIAN_FRONTEND=dialog
COPY docker-entrypoint.sh /usr/local/bin

# Setting the hashtopolis document root is done at build time. Because the www-data user cannot write to the apache config folder.
COPY 000-default.conf /tmp/
RUN envsubst '${HASHTOPOLIS_DOCUMENT_ROOT} ${HASHTOPOLIS_BINARIES_PATH}' < /tmp/000-default.conf > /etc/apache2/sites-available/000-default.conf && rm /tmp/000-default.conf

ENTRYPOINT [ "docker-entrypoint.sh" ]
# ----END----


# DEVELOPMENT Image
# ----BEGIN----
FROM hashtopolis-server-base AS hashtopolis-server-dev

# Install python (unittests)
RUN apt-get update \
    && apt-get install -y python3 python3-pip python3-requests python3-pytest libtool unzip zstd

# Setting up development requirements, install xdebug via PIE (PECL is deprecated)
RUN pie install --skip-enable-extension xdebug/xdebug:3.5.3 \
    && XDEBUG_SO="$(find /usr/local/lib/php/extensions/ -name xdebug.so -print -quit)" \
    && test -n "$XDEBUG_SO" \
    && echo "zend_extension=$XDEBUG_SO" > /usr/local/etc/php/conf.d/xdebug.ini \
    && echo "xdebug.mode = debug" >> /usr/local/etc/php/conf.d/xdebug.ini \
    && echo "xdebug.start_with_request = yes" >> /usr/local/etc/php/conf.d/xdebug.ini \
	&& echo "xdebug.client_port = 9003" >> /usr/local/etc/php/conf.d/xdebug.ini \
	&& echo "xdebug.idekey = PHPSTORM" >> /usr/local/etc/php/conf.d/xdebug.ini \
    \
    # Configuring PHP \
    && touch "/usr/local/etc/php/conf.d/custom.ini" \
	&& echo "display_errors = 1" >> /usr/local/etc/php/conf.d/custom.ini \
	&& echo "memory_limit = 256m" >> /usr/local/etc/php/conf.d/custom.ini \
	&& echo "upload_max_filesize = 256m" >> /usr/local/etc/php/conf.d/custom.ini \
	&& echo "max_execution_time = 60" >> /usr/local/etc/php/conf.d/custom.ini \
	&& echo "log_errors = On" >> /usr/local/etc/php/conf.d/custom.ini \
	&& echo "error_log = /dev/stderr" >> /usr/local/etc/php/conf.d/custom.ini \
    # xz.max_memory caps the memory (in bytes) allocated for the decompression dictionary when reading .xz files, 
    # preventing memory exhaustion from crafted or excessively compressed archives. 
    # Max. memory is set here to value 128 MiB.
    && echo "xz.max_memory = 134217728" >> /usr/local/etc/php/conf.d/custom.ini

# Install python (unittests)
RUN apt-get update \
    && apt-get install -y python3 python3-venv

# Create virtualenv for Python test dependencies (isolates from system-managed packages)
RUN python3 -m venv /opt/venv
ENV PATH="/opt/venv/bin:$PATH"

# install dependencies from ./ci/apiv2/requirements.txt
COPY ./ci/apiv2/requirements.txt /tmp/requirements.txt
RUN /opt/venv/bin/pip install -r /tmp/requirements.txt

# install python-hashtopolis (floating, always newest; cannot be hashed in requirements.txt)
RUN /opt/venv/bin/pip install git+https://github.com/hashtopolis/python-hashtopolis.git@main

# Adding VSCode user and fixing permissions
RUN groupadd vscode && useradd -rm -d /var/www -s /bin/bash -g vscode -G www-data -u 1001 vscode \
    && chown -R vscode:www-data /var/www /opt/venv \
    && chmod -R g+w /var/www

# This is a seperate step so that changes to the code do not cause the container to be rebuild
# And it will be ran last
COPY --chown=vscode:www-data . ${HASHTOPOLIS_DOCUMENT_ROOT}/..

USER vscode
# ----END----


# PRODUCTION Image
# ----BEGIN----
FROM hashtopolis-server-base AS hashtopolis-server-prod

COPY --chown=www-data:www-data ./src/ $HASHTOPOLIS_DOCUMENT_ROOT

# protect install/update directory
RUN echo "Order deny,allow\nDeny from all" > "${HASHTOPOLIS_DOCUMENT_ROOT}/install/.htaccess"

RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && touch "/usr/local/etc/php/conf.d/custom.ini" \
    && echo "memory_limit = 256m" >> /usr/local/etc/php/conf.d/custom.ini \
    && echo "upload_max_filesize = 256m" >> /usr/local/etc/php/conf.d/custom.ini \
    && echo "max_execution_time = 60" >> /usr/local/etc/php/conf.d/custom.ini \
    && echo "display_errors = 0" >> /usr/local/etc/php/conf.d/custom.ini \
    # xz.max_memory caps the memory (in bytes) allocated for the decompression dictionary when reading .xz files, 
    # preventing memory exhaustion from crafted or excessively compressed archives. 
    # Max. memory is set here to value 128 MiB.
    && echo "xz.max_memory = 134217728" >> /usr/local/etc/php/conf.d/custom.ini

USER www-data
# ----END----
