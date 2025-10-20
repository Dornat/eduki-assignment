Feature: Placeholders

    Scenario: Check placeholders
        Given I set placeholder "%placeholder1%" to "1"
        Given I set placeholder "%placeholder2%" to "2"
        Given I have a data:
            | val1   | %placeholder1%           |
            | nested | {"val2": %placeholder2%} |
        Then the "val1" property should be equal to "1"
        Then the "val1" property should be equal to "%placeholder1%"
        Then the "nested.val2" property should be equal to "2"
        Then the "nested.val2" property should be equal to "%placeholder2%"
        Given response content should be equal to:
        """
        {"val1":1,"nested":{"val2":2}}
        """
        And the "" property should contain JSON array:
        """
        {"val2":2}
        """
        And the response body should contain JSON array:
        """
        {"val2":2}
        """
