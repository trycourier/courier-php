<?php

declare(strict_types=1);

namespace Courier\Services\Users;

use Courier\Client;
use Courier\Core\Exceptions\APIException;
use Courier\Core\Util;
use Courier\RequestOptions;
use Courier\ServiceContracts\Users\TokensContract;
use Courier\Users\Tokens\TokenAddSingleParams\Device;
use Courier\Users\Tokens\TokenAddSingleParams\ProviderKey;
use Courier\Users\Tokens\TokenAddSingleParams\Tracking;
use Courier\Users\Tokens\TokenGetResponse;
use Courier\Users\Tokens\TokenListResponse;
use Courier\Users\Tokens\TokenUpdateParams\Patch;
use Courier\Users\Tokens\UserToken;

/**
 * Register and manage the APNS and FCM device tokens Courier delivers push notifications to.
 *
 * @phpstan-import-type PatchShape from \Courier\Users\Tokens\TokenUpdateParams\Patch
 * @phpstan-import-type UserTokenShape from \Courier\Users\Tokens\UserToken
 * @phpstan-import-type DeviceShape from \Courier\Users\Tokens\TokenAddSingleParams\Device
 * @phpstan-import-type ExpiryDateShape from \Courier\Users\Tokens\TokenAddSingleParams\ExpiryDate
 * @phpstan-import-type TrackingShape from \Courier\Users\Tokens\TokenAddSingleParams\Tracking
 * @phpstan-import-type RequestOpts from \Courier\RequestOptions
 */
final class TokensService implements TokensContract
{
    /**
     * @api
     */
    public TokensRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new TokensRawService($client);
    }

    /**
     * @api
     *
     * Returns one device token with its provider key, status and status reason, expiry date, and any properties stored alongside it.
     *
     * @param string $token the full token string
     * @param string $userID The user's ID. This can be any uniquely identifiable string.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $token,
        string $userID,
        RequestOptions|array|null $requestOptions = null,
    ): TokenGetResponse {
        $params = Util::removeNulls(['userID' => $userID]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($token, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Applies a JSON Patch to a device token, changing its status, expiry, or properties without re-registering it.
     *
     * @param string $token path param: The full token string
     * @param string $userID Path param: The user's ID. This can be any uniquely identifiable string.
     * @param list<Patch|PatchShape> $patch Body param
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $token,
        string $userID,
        array $patch,
        RequestOptions|array|null $requestOptions = null,
    ): mixed {
        $params = Util::removeNulls(['userID' => $userID, 'patch' => $patch]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->update($token, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Returns every device token registered for a user, each with its provider key, status, and expiry date.
     *
     * @param string $userID The user's ID. This can be any uniquely identifiable string.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function list(
        string $userID,
        RequestOptions|array|null $requestOptions = null
    ): TokenListResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list($userID, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Deletes one device token for a user, addressed by the token value, so push sends no longer target that device.
     *
     * @param string $token the full token string
     * @param string $userID The user's ID. This can be any uniquely identifiable string.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $token,
        string $userID,
        RequestOptions|array|null $requestOptions = null,
    ): mixed {
        $params = Util::removeNulls(['userID' => $userID]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->delete($token, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Replaces a user's device tokens with the list you send. Every stored token that isn't in the list is deleted. To add or update one token and keep the rest, use `PUT /users/{user_id}/tokens/{token}`.
     *
     * @param string $userID The user's ID. This can be any uniquely identifiable string.
     * @param list<UserToken|UserTokenShape> $tokens every device token the user should have after this call
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function addMultiple(
        string $userID,
        array $tokens,
        RequestOptions|array|null $requestOptions = null,
    ): mixed {
        $params = Util::removeNulls(['tokens' => $tokens]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->addMultiple($userID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Registers one device token for a user against a provider key, overwriting the token if it already exists. Push sends resolve tokens per user.
     *
     * @param string $token path param: The full token string
     * @param string $userID Path param: The user's ID. This can be any uniquely identifiable string.
     * @param ProviderKey|value-of<ProviderKey> $providerKey Body param
     * @param Device|DeviceShape|null $device body param: Information about the device the token came from
     * @param ExpiryDateShape|null $expiryDate Body param: When the token expires. Accepts a date, or the boolean `false` to disable expiration entirely. ISO 8601 is recommended (for example `2026-10-25T00:00:00.000Z`). A value that cannot be parsed as a date is rejected; it is not treated as "no expiration" and does not fall back to the default. `true` is not a supported value. Omit the field to use the default, which expires a token that has not been re-registered for 60 days.
     * @param mixed $properties body param: Properties about the token
     * @param Tracking|TrackingShape|null $tracking body param: Tracking information about the device the token came from
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function addSingle(
        string $token,
        string $userID,
        ProviderKey|string $providerKey,
        Device|array|null $device = null,
        string|bool|null $expiryDate = null,
        mixed $properties = null,
        Tracking|array|null $tracking = null,
        RequestOptions|array|null $requestOptions = null,
    ): mixed {
        $params = Util::removeNulls(
            [
                'userID' => $userID,
                'providerKey' => $providerKey,
                'device' => $device,
                'expiryDate' => $expiryDate,
                'properties' => $properties,
                'tracking' => $tracking,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->addSingle($token, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
