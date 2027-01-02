# # GetAdBudget200ResponseAdBudgetAccountsInner

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**state** | **string** | &#x60;requested&#x60; while it opens (see &#x60;waitingFor&#x60;), &#x60;open&#x60; once ads can run, &#x60;failed&#x60; when it could not be opened, &#x60;paused&#x60; while you paused it, &#x60;suspended&#x60; while the network disabled it, &#x60;settling&#x60; from a close until its final charge, &#x60;closed&#x60; after. |
**waiting_for** | **string** | While &#x60;requested&#x60;: &#x60;enrollment&#x60; (the workspace&#39;s application is not approved yet), &#x60;funding&#x60; (add the amount in &#x60;message&#x60; to open the saved request), &#x60;capacity&#x60; (queued, nothing needed now) or &#x60;provisioning&#x60; (being created, usually minutes). Null otherwise.  Without enough balance, &#x60;capacity&#x60; can change to &#x60;funding&#x60; when its turn comes. |
**reason** | **string** | The sentence to show. Null while open with nothing to say. |
**message** | **string** | Same as &#x60;reason&#x60;. |
**taking_longer** | **bool** | True when opening takes longer than usual; &#x60;message&#x60; says so. |
**platform_status** | **string** | The network&#39;s own status of the account (for example &#x60;active&#x60;, &#x60;disabled&#x60;, &#x60;unsettled&#x60;). Null before the first check. |
**settles_at** | **\DateTime** | When the final charge of a settling account runs. |
**closes_unused_at** | **\DateTime** | When Zernio closes the account for having no campaigns and no spend. Null unless you were warned. |
**can_keep** | **bool** | Whether &#x60;POST /v1/ads/accounts/{accountId}/keep&#x60; works now: only while warned, once per account. |
**can_pause** | **bool** | Whether &#x60;POST /v1/ads/accounts/{accountId}/pause&#x60; works now. |
**can_resume** | **bool** | Whether &#x60;POST /v1/ads/accounts/{accountId}/resume&#x60; works now. |
**id** | **string** | The ad account by Zernio&#39;s id (&#x60;managedAdAccountId&#x60;). |
**enrollment_id** | **string** | The business (application) the account was opened for. | [optional]
**account_id** | **string** | The ads account id to use with the other ads endpoints. Null until the account is open, and once it is closed. |
**profile_id** | **string** |  |
**platform** | **string** |  |
**name** | **string** |  |
**currency** | **string** | Account billing currency (&#x60;USD&#x60;, &#x60;EUR&#x60;, or &#x60;GBP&#x60;). |
**platform_ad_account_id** | **string** |  |
**status** | [**\Zernio\Model\ManagedAdAccountStatus**](ManagedAdAccountStatus.md) |  |
**replacement_status** | **string** | Progress of an automatic replacement for this account, when one was started. | [optional]
**pause** | [**\Zernio\Model\GetAdBudget200ResponseAdBudgetAccountsInnerAllOfPause**](GetAdBudget200ResponseAdBudgetAccountsInnerAllOfPause.md) |  |
**monthly_cap_cents** | **int** | Your own monthly cap on the account, in USD cents. Null when none. |
**spend_month_cents** | **int** | The account&#39;s media spend charged this calendar month (UTC), in USD cents. |
**native_spend_month_cents** | **int** | Non-USD accounts only: media spend charged this calendar month in the account&#39;s native currency cents. | [optional]
**resumed_at** | **\DateTime** | When Zernio last switched the account&#39;s campaigns back on after a pause. |
**daily_budget_limit** | [**\Zernio\Model\GetAdBudget200ResponseAdBudgetAccountsInnerAllOfDailyBudgetLimit**](GetAdBudget200ResponseAdBudgetAccountsInnerAllOfDailyBudgetLimit.md) |  | [optional]
**created_at** | **\DateTime** | When the account was asked for. |
**opened_at** | **\DateTime** | When the ad network opened the account. Null until then. | [optional]
**conversions** | [**\Zernio\Model\ManagedConversions**](ManagedConversions.md) |  |
**transition** | **string** | Zernio is switching the account back on (&#x60;switching_on&#x60;: paused for the balance, now above &#x60;resumesAboveCents&#x60;) or off (&#x60;switching_off&#x60;: while its pause call runs). Set until the network confirms, a minute at most; read the budget again until it is null. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
