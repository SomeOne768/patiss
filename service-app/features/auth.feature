Feature: Authentication pages
  In order to access my account
  As a visitor
  I want to see the login and register pages

  Scenario: Visiting the login page
    When I am on "/login"
    Then I should see "Connexion"

  Scenario: Visiting the register page
    When I am on "/register"
    Then I should see "Créer un compte"
