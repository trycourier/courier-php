<?php

declare(strict_types=1);

namespace Courier\Services;

use Courier\Client;
use Courier\Core\Exceptions\APIException;
use Courier\Core\Util;
use Courier\Journeys\CancelJourneyResponse\RunIDBranch;
use Courier\Journeys\CancelJourneyResponse\TokenBranch;
use Courier\Journeys\JourneyListParams\Version;
use Courier\Journeys\JourneyResponse;
use Courier\Journeys\JourneysInvokeResponse;
use Courier\Journeys\JourneysListResponse;
use Courier\Journeys\JourneyState;
use Courier\Journeys\JourneyVersionsListResponse;
use Courier\RequestOptions;
use Courier\ServiceContracts\JourneysContract;
use Courier\Services\Journeys\RunsService;
use Courier\Services\Journeys\TemplatesService;

/**
 * Build, version, publish, invoke, and cancel multi-step notification workflows, along with the templates scoped to them.
 *
 * @phpstan-import-type RequestOpts from \Courier\RequestOptions
 */
final class JourneysService implements JourneysContract
{
    /**
     * @api
     */
    public JourneysRawService $raw;

    /**
     * @api
     */
    public TemplatesService $templates;

    /**
     * @api
     */
    public RunsService $runs;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new JourneysRawService($client);
        $this->templates = new TemplatesService($client);
        $this->runs = new RunsService($client);
    }

    /**
     * @api
     *
     * Creates a journey from a set of nodes, in draft state unless you pass a published state. The top-level `nodes` list needs exactly one trigger node and must end with an exit node (an early exit inside a branch path is fine). Don't send node ids: the server generates them, and a request that includes one is rejected. Send nodes can't be included until their templates exist, so create the journey, add its templates, then replace the journey with the send nodes.
     *
     * @param string $name Body param
     * @param list<mixed> $nodes Body param
     * @param string $cancelationToken Body param: Cancelation token stored on the journey definition. It tags every run the journey creates so that `POST /journeys/cancel` can later cancel those runs by token. Accepts a templated string such as `order-{{data.order_id}}`, which is resolved per run when the journey is invoked. On a replace, omitting this field preserves any existing token and sending a value replaces it.
     * @param bool $enabled Body param
     * @param JourneyState|value-of<JourneyState> $state body param: Lifecycle state of a journey
     * @param string $idempotencyKey Header param: A unique key that makes this request idempotent. If Courier receives another request with the same `Idempotency-Key`, it returns the stored response from the first request without performing the operation again (including the original status code and any error). Use it to safely retry `POST` requests after network failures without risking duplicate sends. The key is scoped to this endpoint.
     * @param string $xIdempotencyExpiration Header param: How long to keep the idempotency key, in seconds, such as `604800` for one week. Send a number of seconds, not a timestamp or date: the API caps any value at 1 year (`31536000`). Only applies when `Idempotency-Key` is provided. If omitted, the key is retained for 25 hours.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $name,
        array $nodes,
        ?string $cancelationToken = null,
        ?bool $enabled = null,
        JourneyState|string|null $state = null,
        ?string $idempotencyKey = null,
        ?string $xIdempotencyExpiration = null,
        RequestOptions|array|null $requestOptions = null,
    ): JourneyResponse {
        $params = Util::removeNulls(
            [
                'name' => $name,
                'nodes' => $nodes,
                'cancelationToken' => $cancelationToken,
                'enabled' => $enabled,
                'state' => $state,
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
     * Fetch a journey by id. Pass `?version=draft` (default `published`) to retrieve the working draft, or `?version=vN` to retrieve a historical version.
     *
     * @param string $templateID Journey id
     * @param string $version version selector: `draft`, `published` (default), or `vN`
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $templateID,
        ?string $version = null,
        RequestOptions|array|null $requestOptions = null,
    ): JourneyResponse {
        $params = Util::removeNulls(['version' => $version]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($templateID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Lists the workspace's journeys, each carrying a name, state, and enabled flag. Paged by cursor.
     *
     * @param string $cursor A cursor token for pagination. Use the cursor from the previous response to fetch the next page of results.
     * @param Version|value-of<Version> $version The version of journeys to retrieve. Accepted values are published (for published journeys) or draft (for draft journeys). Defaults to published.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function list(
        ?string $cursor = null,
        Version|string $version = 'published',
        RequestOptions|array|null $requestOptions = null,
    ): JourneysListResponse {
        $params = Util::removeNulls(['cursor' => $cursor, 'version' => $version]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Archives a journey so it can no longer be invoked. Runs already in flight continue to completion, so archiving never strands a user mid-sequence.
     *
     * @param string $templateID Journey id
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function archive(
        string $templateID,
        RequestOptions|array|null $requestOptions = null
    ): mixed {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->archive($templateID, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Cancels in-flight journey runs, either every run sharing a cancelation token or one run by id. Use it to stop a sequence when the event resolves.
     *
     * @param string $cancelationToken Body param
     * @param string $idempotencyKey Header param: A unique key that makes this request idempotent. If Courier receives another request with the same `Idempotency-Key`, it returns the stored response from the first request without performing the operation again (including the original status code and any error). Use it to safely retry `POST` requests after network failures without risking duplicate sends. The key is scoped to this endpoint.
     * @param string $xIdempotencyExpiration Header param: How long to keep the idempotency key, in seconds, such as `604800` for one week. Send a number of seconds, not a timestamp or date: the API caps any value at 1 year (`31536000`). Only applies when `Idempotency-Key` is provided. If omitted, the key is retained for 25 hours.
     * @param string $runID Body param
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function cancel(
        ?string $cancelationToken = null,
        ?string $idempotencyKey = null,
        ?string $xIdempotencyExpiration = null,
        ?string $runID = null,
        RequestOptions|array|null $requestOptions = null,
    ): TokenBranch|RunIDBranch {
        $params = Util::removeNulls(
            [
                'cancelationToken' => $cancelationToken,
                'idempotencyKey' => $idempotencyKey,
                'xIdempotencyExpiration' => $xIdempotencyExpiration,
                'runID' => $runID,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->cancel(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Starts a journey run for one user and returns a runId. Runs execute asynchronously, so the response arrives before any message is sent.
     *
     * @param string $templateID Path param: A unique identifier representing the journey to be invoked. Accepts a Journey ID or Journey Alias.
     * @param array<string,mixed> $data Body param: Data payload passed to the journey. The expected shape can be predefined using the schema builder in the journey editor. This data is available in journey steps for condition evaluation and template variable interpolation. Can also contain user identifiers (user_id, userId, anonymousId) if not provided elsewhere.
     * @param array<string,mixed> $profile Body param: Profile data for the user. Can contain contact information (email, phone_number), user identifiers (user_id, userId, anonymousId), or any custom profile fields. Profile fields are merged with any existing stored profile for the user. Include context.tenant_id to load a tenant-scoped profile for multi-tenant scenarios.
     * @param string $userID Body param: A unique identifier for the user. If not provided, the system will attempt to resolve the user identifier from profile or data objects.
     * @param string $idempotencyKey Header param: A unique key that makes this request idempotent. If Courier receives another request with the same `Idempotency-Key`, it returns the stored response from the first request without performing the operation again (including the original status code and any error). Use it to safely retry `POST` requests after network failures without risking duplicate sends. The key is scoped to this endpoint.
     * @param string $xIdempotencyExpiration Header param: How long to keep the idempotency key, in seconds, such as `604800` for one week. Send a number of seconds, not a timestamp or date: the API caps any value at 1 year (`31536000`). Only applies when `Idempotency-Key` is provided. If omitted, the key is retained for 25 hours.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function invoke(
        string $templateID,
        ?array $data = null,
        ?array $profile = null,
        ?string $userID = null,
        ?string $idempotencyKey = null,
        ?string $xIdempotencyExpiration = null,
        RequestOptions|array|null $requestOptions = null,
    ): JourneysInvokeResponse {
        $params = Util::removeNulls(
            [
                'data' => $data,
                'profile' => $profile,
                'userID' => $userID,
                'idempotencyKey' => $idempotencyKey,
                'xIdempotencyExpiration' => $xIdempotencyExpiration,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->invoke($templateID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Lists a journey's published versions, most recent first, so you have a version id to roll back to. Every version comes back in one page.
     *
     * @param string $templateID Journey id
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function listVersions(
        string $templateID,
        RequestOptions|array|null $requestOptions = null
    ): JourneyVersionsListResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->listVersions($templateID, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Publishes a journey's current draft as a new version, making it live for new runs. Pass a version instead to roll back to an earlier one. A rollback also replaces the draft with that version, so unpublished changes are lost.
     *
     * @param string $templateID Path param: Journey id
     * @param string $version Body param
     * @param string $idempotencyKey Header param: A unique key that makes this request idempotent. If Courier receives another request with the same `Idempotency-Key`, it returns the stored response from the first request without performing the operation again (including the original status code and any error). Use it to safely retry `POST` requests after network failures without risking duplicate sends. The key is scoped to this endpoint.
     * @param string $xIdempotencyExpiration Header param: How long to keep the idempotency key, in seconds, such as `604800` for one week. Send a number of seconds, not a timestamp or date: the API caps any value at 1 year (`31536000`). Only applies when `Idempotency-Key` is provided. If omitted, the key is retained for 25 hours.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function publish(
        string $templateID,
        ?string $version = null,
        ?string $idempotencyKey = null,
        ?string $xIdempotencyExpiration = null,
        RequestOptions|array|null $requestOptions = null,
    ): JourneyResponse {
        $params = Util::removeNulls(
            [
                'version' => $version,
                'idempotencyKey' => $idempotencyKey,
                'xIdempotencyExpiration' => $xIdempotencyExpiration,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->publish($templateID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Replaces a journey's working draft, leaving the published version live until you publish. Reach for this when editing a journey already running. Start from the draft (`GET /journeys/{templateId}?version=draft`), not the published version, or unpublished changes are lost.
     *
     * @param string $templateID Journey id
     * @param list<mixed> $nodes
     * @param string $cancelationToken Cancelation token stored on the journey definition. It tags every run the journey creates so that `POST /journeys/cancel` can later cancel those runs by token. Accepts a templated string such as `order-{{data.order_id}}`, which is resolved per run when the journey is invoked. On a replace, omitting this field preserves any existing token and sending a value replaces it.
     * @param JourneyState|value-of<JourneyState> $state lifecycle state of a journey
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function replace(
        string $templateID,
        string $name,
        array $nodes,
        ?string $cancelationToken = null,
        ?bool $enabled = null,
        JourneyState|string|null $state = null,
        RequestOptions|array|null $requestOptions = null,
    ): JourneyResponse {
        $params = Util::removeNulls(
            [
                'name' => $name,
                'nodes' => $nodes,
                'cancelationToken' => $cancelationToken,
                'enabled' => $enabled,
                'state' => $state,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->replace($templateID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
