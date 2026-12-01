# # CreateInviteTokenRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**scope** | **string** | &#39;all&#39; grants access to all profiles, &#39;profiles&#39; restricts to specific profiles |
**profile_ids** | **string[]** | Required if scope is &#39;profiles&#39;. Array of profile IDs to grant access to. | [optional]
**role** | **string** | Org role granted to the invitee. Defaults to &#39;member&#39;.  - &#39;admin&#39;: manages the team (invite/remove members, change roles and access) and billing, but not ownership transfer or account deletion. - &#39;billing_admin&#39; (displayed as Billing Manager): manages billing only. - &#39;viewer&#39;: a read-only member who can view everything in their profile scope but cannot perform any content mutation (publish, edit, delete, connect accounts). - &#39;approver&#39;: sees only the posts and calendar of their profile scope and approves or rejects posts in &#x60;pending_approval&#x60; there (&#x60;POST /v1/posts/{postId}/review&#x60;). Every other write is refused with 403, and so are reads outside publishing and accounts. Approvers are free: billing is per connected account, never per member. | [optional] [default to 'member']
**disabled_resource_groups** | **string[]** | Resource groups the invitee may not use once they join (the same groups as restricted API keys). Omitted or empty means full access.  Their dashboard hides those sections, and every API request into a disabled group, with any credential they hold, is refused with 403. Groups the caller lacks themselves are always added. | [optional]
**read_only** | **bool** | Deprecated. Use role &#39;viewer&#39; instead. When true, the invite is created with role &#39;viewer&#39;. Cannot be combined with role &#39;billing_admin&#39;, &#39;admin&#39; or &#39;approver&#39;. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
