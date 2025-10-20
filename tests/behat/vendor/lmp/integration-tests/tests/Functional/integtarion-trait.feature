Feature: Integration Trait Feature

    Scenario: Creating a user
        Given I have a user "testUser1" with the following data:
            | username | testUser                  |
            | slug     | testUser                  |
            | email    | testUser@mail.com         |
            | password | test                      |
            | enabled  | true                      |
            | locked   | false                     |
            | salt     | someverylongsaltforbcrypt |
        Then the response status code should be 200
        And the response body should contain JSON array:
        """
        {
            "request_body": {
                "username": "testUser",
                "slug": "testUser",
                "email": "testUser@mail.com",
                "password": "test",
                "enabled": true,
                "locked": false,
                "salt": "someverylongsaltforbcrypt"
            },
            "id": testUser1
        }
        """
        Given I set the "firstTestHeader" header to be "firstTestValue"
        And I set the "secondTestHeader" header to be "secondTestValue"
        When I request a user with id "testUser1"
        Then the response status code should be 200
        And the response headers should contain "firstTestHeader" with the value "firstTestValue"
        And the response headers should contain "secondTestHeader" with the value "secondTestValue"
