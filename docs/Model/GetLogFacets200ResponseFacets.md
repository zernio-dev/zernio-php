# # GetLogFacets200ResponseFacets

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**status** | **array<string,int>** | Logs per status |
**type** | **array<string,int>** | Logs per log category |
**platform** | **array<string,int>** | Logs per platform |
**route** | **array<string,int>** | Most frequent API routes (route pattern to count) |
**route_total** | **int** | Distinct routes in the window |
**account** | **array<string,int>** | Most frequent connected accounts (account ID to count) |
**account_total** | **int** | Distinct accounts in the window |
**error** | **array<string,int>** | Most frequent error messages among failed logs |
**error_total** | **int** | Distinct error messages in the window |
**status_code** | **array<string,int>** | Logs per HTTP status code |
**api_key** | **array<string,int>** | Most frequent API keys by request count (API key ID to count) |
**api_key_total** | **int** | Distinct API keys in the window |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
