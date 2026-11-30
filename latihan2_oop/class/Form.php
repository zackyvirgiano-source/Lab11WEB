
<?php

class Form
{
    private $fields = [];
    private $action;
    private $submit;

    // Constructor
    public function __construct($action = "", $submit = "Submit")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    // Menambahkan field
    public function addField($name, $label, $type = "text", $options = [], $required = false, $default = "")
    {
        $allowed = ["text", "date", "textarea", "select", "radio", "checkbox", "password"];

        if (!in_array($type, $allowed, true)) {
            $type = "text";
        }

        $this->fields[] = [
            "name" => $name,
            "label" => $label,
            "type" => $type,
            "options" => $options,
            "required" => $required,
            "default" => $default
        ];
    }

    // Mengamankan output HTML
    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    // Menampilkan form
    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST">';
        echo '<table>';

        foreach ($this->fields as $field) {
            $name = $this->e($field["name"]);
            $default = $this->e($field["default"]);
            $required = $field["required"] ? " required" : "";

            echo '<tr><td><label>' . $this->e($field["label"]) . '</label></td>';
            echo '<td>';

            switch ($field["type"]) {

                case "textarea":
                    echo '<textarea name="' . $name . '" rows="4"' . $required . '>';
                    echo $default;
                    echo '</textarea>';
                    break;

                case "select":
                    echo '<select name="' . $name . '"' . $required . '>';

                    foreach ($field["options"] as $value => $label) {
                        $selected = ($value == $field["default"]) ? " selected" : "";

                        echo '<option value="' . $this->e($value) . '"' . $selected . '>';
                        echo $this->e($label);
                        echo '</option>';
                    }

                    echo '</select>';
                    break;

                case "radio":
                    foreach ($field["options"] as $value => $label) {
                        echo '<label><input type="radio" name="' . $name . '" value="';
                        echo $this->e($value) . '"' . $required . '>';
                        echo $this->e($label) . '</label> ';
                    }
                    break;

                case "checkbox":
                    foreach ($field["options"] as $value => $label) {
                        echo '<label><input type="checkbox" name="' . $name . '[]" value="';
                        echo $this->e($value) . '">';
                        echo $this->e($label) . '</label> ';
                    }
                    break;

                default:
                    echo '<input type="' . $this->e($field["type"]) . '" name="';
                    echo $name . '" value="' . $default . '"' . $required . '>';
            }

            echo '</td></tr>';
        }

        echo '<tr><td colspan="2">';
        echo '<button type="submit">' . $this->e($this->submit) . '</button>';
        echo '</td></tr>';

        echo '</table>';
        echo '</form>';
    }
}

?>
