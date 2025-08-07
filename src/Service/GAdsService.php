<?php

namespace AiNegativeKW\Service;

use Google\Ads\GoogleAds\Lib\V19\GoogleAdsClient;
use Google\Ads\GoogleAds\Lib\V19\GoogleAdsClientBuilder;
use Google\Ads\GoogleAds\Util\V19\ResourceNames;
use Google\Ads\GoogleAds\V19\Services\GoogleAdsServiceClient;
use Google\Auth\CredentialsLoader;

/**
 * Handle Google Ads authentication and campaign fetching.
 */
class GAdsService
{
    private ?GoogleAdsClient $client = null;

    public function authenticate(array $config): void
    {
        try {
            $builder = new GoogleAdsClientBuilder();
            $builder->fromArray($config);
            $builder->withOAuth2Credential(CredentialsLoader::makeCredentials(
                $config,
                'https://www.googleapis.com/auth/adwords'
            ));
            $this->client = $builder->build();
        } catch (\Throwable $e) {
            error_log($e->getMessage());
            do_action('ai_negative_kw_error', $e);
        }
    }

    /**
     * Fetch campaigns from Google Ads.
     *
     * @return array<int, string>
     */
    public function getCampaigns(int $customerId): array
    {
        if (!$this->client) {
            return [];
        }

        $service = $this->client->getGoogleAdsServiceClient();
        $query   = 'SELECT campaign.id, campaign.name FROM campaign ORDER BY campaign.id';
        $stream  = $service->searchStream($customerId, $query);
        $campaigns = [];

        foreach ($stream->getPage()->getResponseIterator() as $response) {
            foreach ($response->getResults() as $row) {
                $campaigns[$row->getCampaign()->getId()] = $row->getCampaign()->getName();
            }
        }

        return $campaigns;
    }
}
