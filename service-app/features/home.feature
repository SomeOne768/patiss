Feature: Home page
  In order to know the application is up
  As a visitor
  I want to be able to see the home page

  Scenario: Visiting the home page
    When I am on "/"
    Then I should see "Patiss"
