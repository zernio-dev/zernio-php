# # GetAdBudget200ResponseAdBudget

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**state** | **string** | &#x60;not_enrolled&#x60; before applying, &#x60;in_review&#x60; while the application is reviewed, &#x60;rejected&#x60;, then &#x60;active&#x60;, &#x60;low&#x60; (the balance runs out soon), &#x60;empty&#x60; (nothing left) or &#x60;paused&#x60; (an account is paused for the budget). |
**currency** | **string** |  |
**balance_cents** | **int** | The balance available, in cents. Negative while something is owed. |
**owed_cents** | **int** | What the balance is below zero (usually ad spend reported late); the next top-up pays it first. 0 when nothing is owed. |
**owed_explanation** | **string** | The sentence to show while something is owed. |
**negative_breakdown** | [**\Zernio\Model\GetAdBudget200ResponseAdBudgetNegativeBreakdown**](GetAdBudget200ResponseAdBudgetNegativeBreakdown.md) |  | [optional]
**fee_bps** | **int** | The Zernio fee on media spend, in basis points (500 &#x3D; 5%). |
**spend_today_cents** | **int** |  |
**fee_today_cents** | **int** |  |
**spend_month_cents** | **int** |  |
**fee_month_cents** | **int** |  |
**runway_days** | **int** | Whole days of spend the balance covers at the last 7 days&#39; rate. Null without spend. |
**low_balance** | **string** | &#x60;low&#x60; under 2 days of spend, &#x60;critical&#x60; under 6 hours. |
**runs_above_cents** | **int** | Ads run only while the balance is above this, in cents. At or under it, Zernio pauses ads at the next spend check. It comes from the spend guard and rises with fast spend or a large past balance. Null when the balance does not pay ads. |
**resumes_above_cents** | **int** | Ads Zernio paused for the balance switch back on once it is above this, in cents: about twice &#x60;runsAboveCents&#x60;, so they do not switch off again right away. Null when the balance does not pay the ads. |
**enrollment** | [**\Zernio\Model\GetAdBudget200ResponseAdBudgetEnrollment**](GetAdBudget200ResponseAdBudgetEnrollment.md) |  |
**accounts** | [**\Zernio\Model\GetAdBudget200ResponseAdBudgetAccountsInner[]**](GetAdBudget200ResponseAdBudgetAccountsInner.md) |  |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
