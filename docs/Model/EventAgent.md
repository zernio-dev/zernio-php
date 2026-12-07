# # EventAgent

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**name** | **string** | The assistant or agent product. &#x60;other&#x60; for anything else, named in &#x60;vendor&#x60;. |
**vendor** | **string** | The company or product as you know it, e.g. openai, anthropic, Comet. | [optional]
**protocol** | **string** | How the agent reached you: Agentic Commerce Protocol (acp), Universal Commerce Protocol (ucp), a Shopify AI channel order (shopify_agentic), Copilot Checkout, Perplexity buying, an MCP tool call, a business messaging agent, or an agent driving a browser on your site. | [optional]
**involvement** | **string** | Defaults to executed when &#x60;protocol&#x60; is given, else referred. | [optional]
**verified** | **bool** | Set only by Zernio, after checking a Web Bot Auth or Visa Trusted Agent Protocol signature. A value sent through the API is stored as false. | [optional]
**verification_method** | **string** |  | [optional]
**session_id** | **string** | The agent&#39;s session, checkout or conversation id. | [optional]
**run_id** | **string** | The agent&#39;s run id, when it has one apart from the session. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
