<?php

namespace Test\Lucinda\Framework\Support\Mocks\OAuth2;

/**
 * Retains single-use authorization records for framework state-contract tests
 */
final class StateStorage implements \Lucinda\Framework\OAuth2\StateStorage
{
    /**
     * Authorization-state records retained by the storage double
     */
    public array $saved = [];
    /**
     * Whether the state double has already consumed its single-use record
     */
    public array $consumed = [];
    /**
     * Whether this test double accepts the attempted state consumption
     */
    public bool $accepted = true;
    /**
     * Controlled failure returned or thrown by the state-storage double
     */
    public ?\Throwable $failure = null;

    /**
     * Records the supplied state in this in-memory persistence double
     *
     * @param string $state Browser-bound correlation value for the
     * authorization attempt
     * @param string $vendorName OAuth2 provider identifier associated with the
     * stored identity
     * @param int $validUntil Absolute Unix timestamp after which the state is
     * no longer valid
     * @param string $browserProofHash Browser-proof digest bound to the stored
     * authorization state
     * @return void
     * @throws \Throwable If the isolated test fixture cannot be arranged or
     * completed
     */
    public function save(
        string $state,
        string $vendorName,
        int $validUntil,
        string $browserProofHash
    ): void {
        if ($this->failure) {
            throw $this->failure;
        }
        $this->saved[] = [$state, $vendorName, $validUntil, $browserProofHash];
    }

    /**
     * Returns the controlled state once and records its consumption
     *
     * @param string $state Browser-bound correlation value for the
     * authorization attempt
     * @param string $vendorName OAuth2 provider identifier associated with the
     * stored identity
     * @param string $browserProofHash Browser-proof digest bound to the stored
     * authorization state
     * @return bool Whether this test double accepts the attempted state
     * consumption
     * @throws \Throwable If the isolated test fixture cannot be arranged or
     * completed
     */
    public function consume(
        string $state,
        string $vendorName,
        string $browserProofHash
    ): bool {
        if ($this->failure) {
            throw $this->failure;
        }
        $this->consumed[] = [$state, $vendorName, $browserProofHash];
        return $this->accepted;
    }

    /**
     * Removes expired records from the in-memory state-storage double
     *
     * @return void
     */
    public function clearExpired(): void
    {
    }
}
