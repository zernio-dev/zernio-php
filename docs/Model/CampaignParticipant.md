# # CampaignParticipant

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** |  |
**campaign_id** | **string** |  |
**creator** | [**\Zernio\Model\CampaignParticipantCreator**](CampaignParticipantCreator.md) |  |
**status** | **string** |  |
**paid_outside** | **bool** | True when the brand pays this creator directly outside Zernio on a treasury campaign. |
**joined_at** | **\DateTime** |  |
**accounts** | [**\Zernio\Model\CampaignParticipantAccountsInner[]**](CampaignParticipantAccountsInner.md) | Social accounts the creator connected, verified once Zernio confirmed the creator owns them. |
**balances** | [**\Zernio\Model\CampaignParticipantBalances**](CampaignParticipantBalances.md) |  |
**flags** | [**\Zernio\Model\CampaignParticipantFlagsInner[]**](CampaignParticipantFlagsInner.md) |  |
**submission_counts** | [**\Zernio\Model\CampaignSubmissionCounts**](CampaignSubmissionCounts.md) |  |
**payout** | [**\Zernio\Model\CampaignParticipantPayout**](CampaignParticipantPayout.md) |  |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
