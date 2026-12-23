# Contributing to Hashtopolis

## Opening Issues

- **Existing issues** — Before opening a new issue, check if a similar issue or feature request already exists.

- **Expected behavior** — If you are unsure whether the behavior you are encountering is expected, check the documentation at https://docs.hashtopolis.org. You can also check the FAQ to see if your problem is already addressed there.

## Code Contributions

- **Coding style** — Enforced by PHP_CodeSniffer with the house ruleset `phpcs.xml.dist` (PSR12-based, with 2-space indentation, K&R braces, two-word `else if` (not `elseif`) with `else`/`else if`/`catch`/`finally` on their own line, and a soft 200-character line limit). Run `composer cs-check` to verify and `composer cs-fix` to auto-fix; inside the devcontainer use `docker exec hashtopolis-server-dev vendor/bin/phpcs`. Frozen (`src/install/updates/`) and generated (`src/dba/models/_sqlx_*`, `src/dba/models/generator.php`) paths are excluded.

- **Test coverage** — Include tests for your changes. Depending on the case this means PHPUnit tests, pytest tests for the API, or both if necessary.

- **Documentation** — Document your code using PHPDoc for PHP code or inline comments where necessary.

## Pull Requests

- **PR titles** should be phrased as an imperative sentence describing what was added, fixed, or changed (e.g., "Add user authentication", "Fix memory leak in worker pool", "Update dependency versions"). The `PR Title` workflow enforces this: the title must start with a verb (past-tense starts are currently tolerated; gerund and third-person starts such as "Fixing ..." or "Fixes ..." are rejected) and must not begin with an issue number - reference issues in the description instead.

- **Issues** — Every pull request that resolves an issue must reference it in the description using a closing keyword (e.g., `closes #123`, `fixes #456`).

- **Branch cleanup** — The person merging the pull request is responsible for deleting the branch after the merge.

## Pull Requests — Backend

When submitting a pull request that includes database migration scripts, adhere to the following:

- **Never alter an existing migration script** that has been released or lived on `master` for any amount of time. Changing a released migration will leave setups that already applied the unaltered script in an inconsistent state that cannot be recovered without manual intervention or deletion.

- **One migration per atomic change** — Create a new migration script for each distinct feature or change. The database must be in a healthy, consistent state between every migration.

- **Dual database support** — New migration scripts must be provided for **both** MySQL and PostgreSQL in their respective directories (`src/migrations/mysql/` and `src/migrations/postgres/`).

- **Timestamp ordering** — Right before a PR with new migration scripts is merged, the script file names must be updated to reflect the actual merge date prefix. This ensures correct ordering across concurrent PRs. Commit this rename into the PR branch before merging.

## Running migrations by hand (dev container)

`src/inc/startup/setup.php` runs the migrations on every container start, and a migration that cannot be applied aborts the setup, which stops the container from coming up at all. That is the right behaviour for a deployment and a nuisance during development: switching to a branch with a different set of migrations leaves a version in `_sqlx_migrations` that the source no longer has, and SQL run against the database by hand collides with what a migration wants to do.
Set `HASHTOPOLIS_MIGRATIONS_ENABLE=0` in `.devcontainer/.env` (gitignored, already read by the devcontainer compose files), then recreate the devcontainer to apply the environment change. The container then starts without touching the migration history. Run migrations when the database is in a state they can be applied to again, either by removing the setting and recreating the devcontainer again (a restart alone retains the old environment), or with `sqlx` directly:

```bash
docker exec -w /var/www/html/src hashtopolis-server-dev \
  sqlx migrate run --source migrations/mysql/ -D mysql://hashtopolis:hashtopolis@hashtopolis-db-dev:3306/hashtopolis
```

A database which has no schema yet is migrated regardless of the setting — the initial setup writes to tables only the migrations create, so a fresh container always comes up usable. The setting is deliberately not offered in the production compose files: a server running against an out-of-date schema fails in ways that are much harder to read than a failed migration.

## Xdebug installation (dev container)

The dev Docker image (`hashtopolis-server-dev`) installs xdebug via [PIE](https://github.com/php/pie) (PHP Installer for Extensions), which is the official replacement for the now-deprecated PECL.

- **PIE** is downloaded as a pinned PHAR (`1.4.8`) from the GitHub releases, verified with a SHA-256 checksum, and placed at `/usr/local/bin/pie`.
- **xdebug** is installed with `pie install --skip-enable-extension xdebug/xdebug:3.5.3` (version-pinned). The `--skip-enable-extension` flag prevents PIE from writing its own ini; a custom `xdebug.ini` is written instead with the project's debug settings (`xdebug.mode = debug`, `xdebug.client_port = 9003`, `xdebug.idekey = PHPSTORM`).
- **Build deps** `libtool` and `unzip` are installed via apt in the same `RUN` block (PIE needs them; pecl didn't).

To bump xdebug or PIE, edit the `Dockerfile` and update both the version pin (`xdebug/xdebug:<version>`) and — if bumping PIE — the PHAR URL + SHA-256. The SHA-256 of a release PHAR can be obtained with `curl -fL https://github.com/php/pie/releases/download/<version>/pie.phar | sha256sum`.

## Dependency pinning (Python API tests)

The pytest suite in `ci/apiv2/` uses pinned dependencies installed into a virtualenv at `/opt/venv` inside the dev container (see `Dockerfile`). The venv's `bin/` is prepended to `PATH`, so `pytest` and `python3` resolve to the venv automatically — no manual activation needed.

- `ci/apiv2/requirements.in` — the human-edited list of direct dependencies (with constraints, e.g. `pytest>=8,<10`). **Edit this file** to add, remove, or constrain a dependency.
- `ci/apiv2/requirements.txt` — the fully resolved, transitively pinned lock file (with hashes), generated by `pip-compile`. **Never hand-edit this file**; regenerate it instead.

To update a dependency (run inside the dev container or anywhere with `pip-tools`):

```
pip install pip-tools
cd ci/apiv2
pip-compile --generate-hashes --output-file requirements.txt requirements.in
```

Then commit both `requirements.in` and the regenerated `requirements.txt`.

The `python-hashtopolis` git dependency is intentionally **not** pinned (it always installs the newest commit from `main`). 
Because a floating git URL cannot be hashed, it is installed separately into the venv in the `Dockerfile` rather than from `requirements.txt`. 
To pin it to a specific commit instead, add `git+https://github.com/hashtopolis/python-hashtopolis.git@<sha>` to `requirements.in` and remove the separate `pip install` line from the `Dockerfile`.

## Dependency pinning (MkDocs/docs build)

The docs build workflow (`.github/workflows/docs.yml`) uses pinned MkDocs dependencies:

- `doc/requirements.in` - the human-edited list of direct dependencies (mkdocs and the plugins enabled in `mkdocs.yml`). **Edit this file** to add, remove, or constrain a dependency. When adding a new plugin to `mkdocs.yml`, also add it here.
- `doc/requirements.txt` - the fully resolved, transitively pinned lock file (with hashes), generated by `pip-compile`. **Never hand-edit this file**; regenerate it instead.

To update a dependency:

```
pip install pip-tools
cd doc
pip-compile --generate-hashes --output-file requirements.txt requirements.in
```

Then commit both `requirements.in` and the regenerated `requirements.txt`.

Note: `doc/requirements.txt` must be compiled with **Python 3.10** to match the `setup-python` version in the workflows. Use a matching environment when regenerating.

