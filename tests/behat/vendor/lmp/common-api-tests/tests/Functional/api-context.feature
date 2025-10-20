Feature: API context

    Scenario: The property should be empty
        Given I have a data:
            | empty_val    | null                                                       |
            | empty_array  | []                                                         |
            | empty_string |                                                            |
            | nested       | {"empty_val": null, "empty_array": [], "empty_string": ""} |
        Then the "empty_val" property should be empty
        And the "empty_array" property should be empty
        And the "empty_string" property should be empty
        And the "nested.empty_val" property should be empty
        And the "nested.empty_array" property should be empty
        And the "nested.empty_string" property should be empty

    Scenario: The property should exist
        Given I have a data:
            | empty_val    | null                                                       |
            | empty_array  | []                                                         |
            | empty_string |                                                            |
            | nested       | {"empty_val": null, "empty_array": [], "empty_string": ""} |
        Then the "empty_val" property should exist
        And the "empty_array" property should exist
        And the "empty_string" property should exist
        And the "nested.empty_val" property should exist
        And the "nested.empty_array" property should exist
        And the "nested.empty_string" property should exist
        And the "not_existing" property should not exist

    Scenario: The property should exist
        Given I have a data:
            | int1       | 1                                                     |
            | float314   | 3.14                                                  |
            | str_qwerty | qwerty                                                |
            | nested     | {"int2": 2, "float315": 3.15, "str_asdfgh": "asdfgh"} |
        Then the "int1" property should be equal to "1"
        And the "float314" property should be equal to "3.14"
        And the "str_qwerty" property should be equal to "qwerty"
        And the "nested.int2" property should be equal to "2"
        And the "nested.float315" property should be equal to "3.15"
        And the "nested.str_asdfgh" property should be equal to "asdfgh"

    Scenario: Array length
        Given I have a data:
            | int1        | 1                                                      |
            | float314    | 3.14                                                   |
            | empty_array | []                                                     |
            | str_qwerty  | qwerty                                              `` |
            | nested      | {"int2": 2, "float315": 3.15, "str_asdfgh": "asdfgh"}  |
        Then the "nested" property should be a JSON array of length 3
        And the "" property should be a JSON array of length 5
        And the body should be a JSON array of length 5
        And the "empty_array" property should be a JSON array of length 0

    Scenario: Another tests
        Given I have a data:
            | int1     | 1                                                     |
            | float314 | 3.14                                                  |
            | null     | null                                                  |
            | nested   | {"int2": 2, "float315": 3.15, "str_asdfgh": "asdfgh"} |
        Then response content should be equal to:
        """
        {"int1":1,"float314":3.14,"null":null,"nested":{"int2":2,"float315":3.15,"str_asdfgh":"asdfgh"}}
        """
        And the response body should contain "str_asdfgh"
        And the "" property should contain JSON array:
        """
        {"int2":2,"float315":3.15,"str_asdfgh":"asdfgh"}
        """
        And the response body should contain JSON array:
        """
        {"float315":3.15,"int2":2,"str_asdfgh":"asdfgh"}
        """
