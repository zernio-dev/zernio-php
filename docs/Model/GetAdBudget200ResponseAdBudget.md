# # GetAdBudget200ResponseAdBudget

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**state** | **string** | &#x60;not_enrolled&#x60; before applying, &#x60;in_review&#x60; while the application is reviewed, &#x60;rejected&#x60;, then &#x60;active&#x60;, &#x60;low&#x60; (the balance runs out soon), &#x60;empty&#x60; (nothing left) or &#x60;paused&#x60; (an account is paused for the budget). |
**currency** | **string** |  |
**balance_cents** | **int** | The balance available, in cents. Negative while something is owed. |
**owed_cents** | **int** | What the balance is below zero (usually ad spend reported late); the next top-up pays it first. 0 when nothing is owed. |
**owed_explanation** | **string** | The sentence to show while something is owed. |
**total_balance_cents** | **int** | The whole balance, as Billing shows it: balanceCents plus promo and bonus credit, less usage not posted yet. Absent before billing is set up. | [optional]
**credit_cents** | **int** | Promo and bonus credit in totalBalanceCents. Ad spend never uses it; only balanceCents pays ads. 0 when there is none. | [optional]
**internal_billing** | **bool** | True for a Zernio internal-testing workspace, whose ads are not paid from the balance. | [optional]
**ads_ever_spent** | **bool** | Whether these ad accounts by Zernio have spent anything yet. False for new accounts with no spend. | [optional]
**negative_breakdown** | [**\Zernio\Model\GetAdBudget200ResponseAdBudgetNegativeBreakdown**](GetAdBudget200ResponseAdBudgetNegativeBreakdown.md) |  | [optional]
**fee_bps** | **int** | The Zernio fee on media spend, in basis points. Current managed ad spend has no platform fee. |
**spend_today_cents** | **int** |  |
**fee_today_cents** | **int** |  |
**spend_month_cents** | **int** |  |
**fee_month_cents** | **int** |  |
**runway_days** | **int** | Whole days of spend the balance covers at the last 7 days&#39; rate. Null without spend. |
**low_balance** | **string** | &#x60;low&#x60; under 2 days of spend, &#x60;critical&#x60; under 6 hours. |
**runs_above_cents** | **int** | Ads run only while the balance is above this, in cents. At or under it, Zernio pauses ads at the next spend check. It comes from the spend guard and rises with fast spend or a large past balance. Null when the balance does not pay ads. |
**resumes_above_cents** | **int** | Ads Zernio paused for the balance switch back on once it is above this, in cents. On Google accounts it equals &#x60;runsAboveCents&#x60;; elsewhere it is about twice it. Null when the balance does not pay the ads. |
**full_speed_above_cents** | **int** | Google: above this balance, in cents, your campaigns run at your own daily budgets. Under it, Zernio lowers them on Google so a day at twice the budget plus the fee fits the balance. Null where Zernio does not size budgets. | [optional]
**first_ad_runs_above_cents** | **int** | Google, before any campaign has a budget: the balance, in cents, above which a first $1/day ad runs. Null otherwise. | [optional]
**live_daily_budget_cents** | **int** | Google: the sum of the daily budgets that can deliver now on your accounts by Zernio, in cents before the fee, as they run on Google. The runway counts at least this plus the fee a day. 0 when none are known (Meta, or not synced yet). | [optional]
**enrollment** | [**\Zernio\Model\GetAdBudget200ResponseAdBudgetEnrollment**](GetAdBudget200ResponseAdBudgetEnrollment.md) |  |
**accounts** | [**\Zernio\Model\GetAdBudget200ResponseAdBudgetAccountsInner[]**](GetAdBudget200ResponseAdBudgetAccountsInner.md) |  |
**pagination** | [**\Zernio\Model\GetManagedAdsEnrollment200ResponsePagination**](GetManagedAdsEnrollment200ResponsePagination.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
