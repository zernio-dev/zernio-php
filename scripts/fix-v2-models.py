"""Correct wire types that PHP generator 7.23.0 cannot represent."""
from pathlib import Path
import sys

lib = Path(sys.argv[1])


def replace(file, old, new):
    path = lib / file
    source = path.read_text()
    if source.count(old) != 1:
        sys.exit(f"Review PHP generation workaround for {file}: expected one occurrence of {old}")
    path.write_text(source.replace(old, new))


# The generated strict enum check compares a JSON boolean to a quoted string.
replace("Model/DiscoveredDarkPost.php", "IS_DARK_POST_TRUE = 'true';", "IS_DARK_POST_TRUE = true;")

# Preserve the distinction between an omitted field and an explicit JSON null.
replace("ObjectSerializer.php", "if ($instance::isNullable($property)) {",
        "if ($instance::isNullable($property) && property_exists($data, $instance::attributeMap()[$property])) {")

# PHP emits empty wrapper models for scalar anyOfs, losing their values.
replace("ObjectSerializer.php", "$instance->$propertySetter(self::deserialize($propertyValue, $type, null));",
        """if (is_scalar($propertyValue) && is_subclass_of($type, ModelInterface::class) && !$type::openAPITypes()) {
                        $instance->$propertySetter($propertyValue);
                    } else {
                        $instance->$propertySetter(self::deserialize($propertyValue, $type, null));
                    }""")

# Flattening the two setup branches drops nullability on these string fields.
for field in ("client_id", "admin_consent_url"):
    setup = "Model/OrganizationConnectionSetup.php"
    replace(setup, f"'{field}' => false", f"'{field}' => true")
    replace(setup, f"throw new \\InvalidArgumentException('non-nullable {field} cannot be null');",
            f"$this->openAPINullablesSetToNull[] = '{field}';")
