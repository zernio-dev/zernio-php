# # GetWebhookLogFacets200ResponseFacets

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**status** | **array<string,int>** | Deliveries per outcome (&#x60;success&#x60;, &#x60;failed&#x60;). An outcome with no deliveries is absent. |
**event** | **array<string,int>** | Deliveries per event type (e.g. &#x60;post.published&#x60;). An event with no deliveries is absent. |
**latency_avg_ms** | **int** | Average response time of your endpoints in milliseconds, over deliveries with a recorded response time. 0 when there are none. |
**latency_p95_ms** | **int** | 95th-percentile response time in milliseconds. 0 when there are none. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
