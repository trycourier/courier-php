<?php

declare(strict_types=1);

namespace Courier\Services;

use Courier\ChannelClassification;
use Courier\Client;
use Courier\Core\Exceptions\APIException;
use Courier\Core\Util;
use Courier\RequestOptions;
use Courier\ServiceContracts\WorkspacePreferencesContract;
use Courier\Services\WorkspacePreferences\TopicsService;
use Courier\WorkspacePreferences\PreferenceLogsListResponse;
use Courier\WorkspacePreferences\PublishPreferencesResponse;
use Courier\WorkspacePreferences\WorkspacePreferenceGetResponse;
use Courier\WorkspacePreferences\WorkspacePreferenceListResponse;

/**
 * Manage the workspace catalog of subscription topics, the sections that group them, and publishing the preference page.
 *
 * @phpstan-import-type RequestOpts from \Courier\RequestOptions
 */
final class WorkspacePreferencesService implements WorkspacePreferencesContract
{
    /**
     * @api
     */
    public WorkspacePreferencesRawService $raw;

    /**
     * @api
     */
    public TopicsService $topics;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new WorkspacePreferencesRawService($client);
        $this->topics = new TopicsService($client);
    }

    /**
     * @api
     *
     * Creates a workspace preference and returns its generated id. Add subscription topics to it afterwards with the topics endpoint.
     *
     * @param string $name body param: Human-readable name for the workspace preference
     * @param string|null $description body param: Optional description shown under the section on the hosted preferences page
     * @param bool|null $hasCustomRouting body param: Whether the workspace preference defines custom routing for its topics
     * @param list<ChannelClassification|value-of<ChannelClassification>>|null $routingOptions Body param: Default channels for the workspace preference. Defaults to empty if omitted.
     * @param string $idempotencyKey Header param: A unique key that makes this request idempotent. If Courier receives another request with the same `Idempotency-Key`, it returns the stored response from the first request without performing the operation again (including the original status code and any error). Use it to safely retry `POST` requests after network failures without risking duplicate sends. The key is scoped to this endpoint.
     * @param string $xIdempotencyExpiration Header param: How long to keep the idempotency key, in seconds, such as `604800` for one week. Send a number of seconds, not a timestamp or date: the API caps any value at 1 year (`31536000`). Only applies when `Idempotency-Key` is provided. If omitted, the key is retained for 25 hours.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $name,
        ?string $description = null,
        ?bool $hasCustomRouting = null,
        ?array $routingOptions = null,
        ?string $idempotencyKey = null,
        ?string $xIdempotencyExpiration = null,
        RequestOptions|array|null $requestOptions = null,
    ): WorkspacePreferenceGetResponse {
        $params = Util::removeNulls(
            [
                'name' => $name,
                'description' => $description,
                'hasCustomRouting' => $hasCustomRouting,
                'routingOptions' => $routingOptions,
                'idempotencyKey' => $idempotencyKey,
                'xIdempotencyExpiration' => $xIdempotencyExpiration,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Returns one workspace preference by id, including its subscription topics, routing options, and custom routing flag.
     *
     * @param string $sectionID id of the workspace preference
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $sectionID,
        RequestOptions|array|null $requestOptions = null
    ): WorkspacePreferenceGetResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($sectionID, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Returns the workspace's preferences, each embedding its subscription topics, routing options, and whether custom routing is allowed.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function list(
        RequestOptions|array|null $requestOptions = null
    ): WorkspacePreferenceListResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Archive a workspace preference. The workspace preference must be empty: delete its topics first, otherwise the request fails with 409.
     *
     * @param string $sectionID id of the workspace preference
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function archive(
        string $sectionID,
        RequestOptions|array|null $requestOptions = null
    ): mixed {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->archive($sectionID, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Returns the history of preference changes in this environment, newest first. Each entry records one change a user made to one subscription topic, and carries the value before it where there was one. Supply user_id to read a single user's history instead of the whole environment.
     *
     * @param string $cursor A cursor from a previous response's paging.cursor. Continue only while paging.more is true; the cursor is omitted on the last page.
     * @param int $limit How many entries to return. Defaults to 25.
     * @param string $since Return only changes at or after this time, as an ISO-8601 date or date-time. A date alone is read as the start of that day in UTC.
     * @param string $tenantID Narrow to the changes this user made in one tenant context. Only valid together with user_id.
     * @param string $userID Return only this user's changes. Omit it to read every change in the environment.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function listLogs(
        ?string $cursor = null,
        int $limit = 25,
        ?string $since = null,
        ?string $tenantID = null,
        ?string $userID = null,
        RequestOptions|array|null $requestOptions = null,
    ): PreferenceLogsListResponse {
        $params = Util::removeNulls(
            [
                'cursor' => $cursor,
                'limit' => $limit,
                'since' => $since,
                'tenantID' => $tenantID,
                'userID' => $userID,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->listLogs(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Publishes the workspace preference page, snapshotting every preference and topic, and returns the page id and a preview URL.
     *
     * @param string|null $brandID Body param: Brand for the hosted page - "default" (workspace default brand), "none" (no brand), or a specific brand id. Defaults to "default".
     * @param string|null $description body param: Description shown under the heading on the hosted preferences page
     * @param string|null $heading body param: Heading shown at the top of the hosted preferences page
     * @param string $idempotencyKey Header param: A unique key that makes this request idempotent. If Courier receives another request with the same `Idempotency-Key`, it returns the stored response from the first request without performing the operation again (including the original status code and any error). Use it to safely retry `POST` requests after network failures without risking duplicate sends. The key is scoped to this endpoint.
     * @param string $xIdempotencyExpiration Header param: How long to keep the idempotency key, in seconds, such as `604800` for one week. Send a number of seconds, not a timestamp or date: the API caps any value at 1 year (`31536000`). Only applies when `Idempotency-Key` is provided. If omitted, the key is retained for 25 hours.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function publish(
        ?string $brandID = null,
        ?string $description = null,
        ?string $heading = null,
        ?string $idempotencyKey = null,
        ?string $xIdempotencyExpiration = null,
        RequestOptions|array|null $requestOptions = null,
    ): PublishPreferencesResponse {
        $params = Util::removeNulls(
            [
                'brandID' => $brandID,
                'description' => $description,
                'heading' => $heading,
                'idempotencyKey' => $idempotencyKey,
                'xIdempotencyExpiration' => $xIdempotencyExpiration,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->publish(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Replace a workspace preference. Full document replacement; missing optional fields are cleared. Topics attached to the workspace preference are unaffected.
     *
     * @param string $sectionID id of the workspace preference
     * @param string $name human-readable name for the workspace preference
     * @param string|null $description Optional description shown under the section on the hosted preferences page. Omit to clear.
     * @param bool|null $hasCustomRouting whether the workspace preference defines custom routing for its topics
     * @param list<ChannelClassification|value-of<ChannelClassification>>|null $routingOptions Default channels for the workspace preference. Omit to clear.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function replace(
        string $sectionID,
        string $name,
        ?string $description = null,
        ?bool $hasCustomRouting = null,
        ?array $routingOptions = null,
        RequestOptions|array|null $requestOptions = null,
    ): WorkspacePreferenceGetResponse {
        $params = Util::removeNulls(
            [
                'name' => $name,
                'description' => $description,
                'hasCustomRouting' => $hasCustomRouting,
                'routingOptions' => $routingOptions,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->replace($sectionID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
