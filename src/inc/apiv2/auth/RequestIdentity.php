<?php

namespace Hashtopolis\inc\apiv2\auth;

use Exception;
use Hashtopolis\dba\Factory;
use Hashtopolis\dba\models\User;
use Hashtopolis\inc\apiv2\model\ApiTokenAPI;
use Hashtopolis\inc\HTException;
use Hashtopolis\inc\utils\AccessUtils;
use Hashtopolis\inc\utils\UserUtils;

/**
 * Who is making an APIv2 request, as established by JWTBeforeHandler.
 *
 * $userId, $username and $rightGroupId are known without touching the database: for a login token they
 * come from the token's claims, so they are as fresh as the token is. Anything else about the user is
 * only available through user(), which reads the complete row from the database on first use.
 *
 * Access-group memberships are deliberately not part of the token: a user added to a group must see
 * its objects straight away, not once the token has been renewed. They are read on first use and kept
 * for the rest of the request, as is the right group of an API token's owner (see isAdmin()).
 */
final class RequestIdentity {
  /** @var int[]|null ids of the user's access groups, loaded on first use */
  private ?array $accessGroupIds = null;

  /** @var bool|null whether the user's right group holds the 'ALL' permissions, resolved on first use */
  private ?bool $isAdmin = null;

  /**
   * @param int $userId id of the user the token was issued to
   * @param string $username
   * @param int $rightGroupId the user's right group, as of when the token was issued
   * @param string $scope the permissions granted by the token: 'ALL', or a JSON-encoded permission dict
   * @param string $aud the token audience, see USER_AUD and ApiTokenAPI::API_AUD
   * @param User|null $user the user's complete row, when it has already been read from the database
   */
  public function __construct(
      public readonly int $userId,
      public readonly string $username,
      public readonly int $rightGroupId,
      public readonly string $scope,
      public readonly string $aud,
      private ?User $user = null,
  ) {
  }

  /**
   * The user the token was issued to, read from the database on first use and kept for the rest of the
   * request. Unlike the fields above, this reflects the database as it is now.
   *
   * @throws HTException when the user no longer exists
   */
  public function user(): User {
    if ($this->user === null) {
      $this->user = UserUtils::getUser($this->userId);
    }
    return $this->user;
  }

  /**
   * Whether the user's right group holds the 'ALL' (administrator) permissions.
   *
   * A login token's scope is the user's right-group permissions, so it answers this without a query.
   * An API token's scope is a permission dict of its own, even for an administrator, so its owner's
   * right group is read, but only when something asks: most requests never do.
   *
   * @throws Exception
   */
  public function isAdmin(): bool {
    if ($this->isAdmin === null) {
      if ($this->aud !== ApiTokenAPI::API_AUD) {
        $this->isAdmin = $this->scope === "ALL";
      }
      else {
        $group = Factory::getRightGroupFactory()->get($this->rightGroupId);
        $this->isAdmin = $group !== null && $group->getPermissions() === "ALL";
      }
    }
    return $this->isAdmin;
  }

  /**
   * Ids of the access groups the user is a member of
   *
   * @return int[]
   * @throws Exception
   */
  public function accessGroupIds(): array {
    if ($this->accessGroupIds === null) {
      $this->accessGroupIds = AccessUtils::getAccessGroupIdsOfUser($this->userId);
    }
    return $this->accessGroupIds;
  }
}
