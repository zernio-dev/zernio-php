def php_string: "'" + . + "'";

.paths | to_entries[] | .key as $path | .value | to_entries[]
| select(.key | IN("get", "put", "post", "delete", "patch", "head", "options"))
| .value as $op
| (if $op["x-pagination"] != "cursor" then "null"
   elif (($op.parameters // []) | any(.in == "query" and .name == "cursor")) then ("query" | php_string)
   else ("body" | php_string) end) as $cursor
| "        ['operationId' => \($op.operationId | php_string), 'method' => \(.key | ascii_upcase | php_string), 'path' => \($path | php_string), 'idempotencyRequired' => \($op["x-idempotency"] == "required"), 'cursor' => \($cursor)],"
