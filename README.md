Got it 👍
Below is a more natural, developer-style README — simple, practical, and less “AI polished”.

Mini SaaS Backend (Laravel)
About

This is a small multi-tenant SaaS backend built using Laravel.
The goal was to design a clean structure where companies can register, manage their own users, subscribe to plans, and access features based on subscription status.

Each company works independently, and data is separated using company_id.

How It Works

When a company registers, an admin user is created automatically.

Users belong to a company.

A company can subscribe to a plan.

Feature access depends on whether the subscription is active.

Roles control what actions users can perform.

Roles

Admin → Can create users and subscribe to plans

Manager → Can view users

Staff → Limited access

Role checks are handled using middleware to keep controllers clean.

Subscription Logic

When subscribing:

start_date is set to current date

end_date is calculated using plan duration

Status is marked as active

If current date crosses end_date, subscription becomes expired, and feature access is blocked (returns 403).

Architecture Choices

Used foreign keys for proper company-level isolation.

Kept business logic (like subscription handling) inside a Service class.

Used Sanctum for token-based API authentication.

Avoided fat controllers by keeping logic structured.

APIs return proper HTTP status codes.

Tech Used

Laravel

MySQL

Sanctum

Eloquent ORM