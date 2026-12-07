# # ListAdAccounts200ResponseAccountsInner

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** | Platform ad account ID (e.g. act_123) | [optional]
**name** | **string** |  | [optional]
**currency** | **string** |  | [optional]
**business_id** | **string** | Meta only. Owning Business Manager ID when available on the grant. | [optional]
**business_name** | **string** | Owning business name when supplied by the platform. | [optional]
**manager_customer_id** | **string** | Google only. The manager (MCC) account this customer is reached through, when it is not reached directly. | [optional]
**status** | **string** | LinkedIn only. LinkedIn&#39;s own ad account status. In practice always &#x60;ACTIVE&#x60;, because the LinkedIn query filters to active accounts. Meta, Google, TikTok and Pinterest report &#x60;accountStatus&#x60; instead; X reports &#x60;approvalStatus&#x60;. | [optional]
**account_status** | **mixed** |  | [optional]
**approval_status** | **string** | X and Reddit only. X&#39;s own ad account approval status, or Reddit&#39;s &#x60;admin_approval&#x60;. Observed X values are &#x60;ACCEPTED&#x60;, &#x60;PENDING&#x60; and &#x60;REJECTED&#x60;, but X does not publish the full vocabulary, so treat an unrecognised value as not usable. Other platforms report &#x60;accountStatus&#x60; or &#x60;status&#x60; instead. | [optional]
**timezone** | **string** | Reddit only. The ad account&#39;s time zone as Reddit reports it (&#x60;time_zone_id&#x60;). Schedules on Reddit ads are read in this zone. | [optional]
**type** | **string** | Reddit only. Reddit&#39;s ad account type, forwarded unchanged. | [optional]
**disable_reason** | **int** | Meta only. Meta&#39;s &#x60;disable_reason&#x60; code, forwarded unchanged.  Present when &#x60;accountStatus&#x60; is &#x60;2&#x60; (DISABLED) and Meta gives a reason; this separates a policy action from a payment problem. Absent when Meta reports no reason, or the connected token cannot read the field.  Meta publishes no stable list of values, so none are enumerated here: resolve the code against Meta&#39;s own ad account reference. | [optional]
**balance** | **float** | TikTok only. Total balance the advertiser can spend (cash plus grant), in whole units of &#x60;currency&#x60;.  Read from the Business Center balance when the connection has a finance role there: the only TikTok source that counts cash held in a shared payment portfolio. Otherwise TikTok&#39;s advertiser-level balance, which can read 0 for a cash-funded advertiser. | [optional]
**cash_balance** | **float** | TikTok only. Cash part of &#x60;balance&#x60;, in whole units of &#x60;currency&#x60;. Absent when the connection has no finance role in the advertiser&#39;s Business Center. | [optional]
**grant_balance** | **float** | TikTok only. Grant (ad credit) part of &#x60;balance&#x60;, in whole units of &#x60;currency&#x60;. Absent when the connection has no finance role in the advertiser&#39;s Business Center. | [optional]
**timezone_name** | **string** | IANA timezone of the ad account (Meta only). Drives daily-budget reset and Insights day boundaries. | [optional]
**timezone_offset_hours_utc** | **float** | Signed UTC offset in hours, reflecting current DST (Meta only). | [optional]
**minimum_daily_budget** | **float** | Meta only. Minimum daily budget for the account, in the account currency&#39;s major units. This is the impressions-billed minimum; other billing events have higher minimums. Absent when the connected token cannot read it. | [optional]
**funding_source** | **string** | Meta only. Meta&#39;s &#x60;funding_source&#x60; ID for the ad account, forwarded unchanged. ABSENT when this connection&#39;s token cannot see billing, when the account has no payment method, and for accounts paid through Business Billing Hub, which still create ads. Absence alone is not a missing payment method. | [optional]
**funding_source_details** | [**\Zernio\Model\ListAdAccounts200ResponseAccountsInnerFundingSourceDetails**](ListAdAccounts200ResponseAccountsInnerFundingSourceDetails.md) |  | [optional]
**billing_status** | **string** | Meta only. Whether the ad account has a payment method:  - &#x60;missing&#x60;: &#x60;accountStatus&#x60; is &#x60;3&#x60; (UNSETTLED) or &#x60;9&#x60; (IN_GRACE_PERIOD), or &#x60;disableReason&#x60; is &#x60;3&#x60; (RISK_PAYMENT). - &#x60;missing&#x60;, effect: ad creation fails at the ad step with Meta code 100 / subcode 1359188. Add a payment method in Meta&#39;s Billing &amp; payments center. - &#x60;ok&#x60;: Meta returns a funding source. This is presence, not validity: Meta can still refuse the card or balance at ad creation. - &#x60;unknown&#x60;: Meta returns no funding source. The token may not see billing, the account may have no payment method, or it is paid through Business Billing Hub (Meta omits the funding source there even for admins). Meta decides at ad creation. | [optional]
**selectable** | **bool** | Meta and X only. Whether the account can create/run ads now. Always present on every Meta and X account. Absent (treat as true) on other platforms. | [optional]
**unusable_reason** | **string** | Meta and X only. Always present on every Meta and X account. Human-readable reason when selectable is false; null when selectable. | [optional]
**selected** | **bool** | Always present. True when the ad account is in this connection&#39;s ad-account selection, or when the connection has no selection (then every ad account is usable).  - For a posting account (e.g. facebook, twitter), the selection of its ads connection applies. - Unrelated to &#x60;selectable&#x60;, which is the platform&#39;s own status. - Writes to an ad account with &#x60;selected: false&#x60; answer 403 &#x60;ad_account_not_selected&#x60;. - &#x60;inScopeOnly&#x3D;true&#x60; lists only the selected ones. | [optional]
**managed_by_zernio** | **bool** | Present (always &#x60;true&#x60;) only on an ad account by Zernio, opened with POST /v1/connect/{platform}/zernio-managed. Such a connection lists only its own ad account, never other accounts of the business or manager behind it. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
