Feature: Discountable flag
  Scenario: Ten cents even discount
    Given I have a voucher "awesome" with following data:
      | discount | 10    |
      | type     | fixed |
    Then I apply voucher "awesome" to the following items:
      """
      [
          {
              "id": 1,
              "price": 10
          },
          {
              "id": 2,
              "price": 10
          }
      ]
      """
    And effective discount should be equal to 10
    And the item with id 1 should have a discount of 5 cents
    And the item with id 2 should have a discount of 5 cents

  Scenario: All items not discountable
    Given I have a voucher "awesome" with following data:
      | discount | 10    |
      | type     | fixed |
    Then I apply voucher "awesome" to the following items:
      """
      [
          {
              "id": 1,
              "price": 10,
              "discountable": false
          },
          {
              "id": 2,
              "price": 10,
              "discountable": false
          }
      ]
      """
    And effective discount should be equal to 0
    And the item with id 1 should have a discount of 0 cents
    And the item with id 2 should have a discount of 0 cents

  Scenario: Single item not discountable
    Given I have a voucher "awesome" with following data:
      | discount | 10    |
      | type     | fixed |
    Then I apply voucher "awesome" to the following items:
      """
      [
          {
              "id": 1,
              "price": 10,
              "discountable": true
          },
          {
              "id": 2,
              "price": 10,
              "discountable": false
          }
      ]
      """
    And effective discount should be equal to 10
    And the item with id 1 should have a discount of 10 cents
    And the item with id 2 should have a discount of 0 cents
