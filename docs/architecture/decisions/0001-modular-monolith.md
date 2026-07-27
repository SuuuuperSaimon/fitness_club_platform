# ADR-0001: Start with a Modular Monolith

## Status

Accepted

## Context

The project is a production-like learning platform for managing fitness clubs and fitness club networks.

The business domain includes organizations, branches, employees, trainers, members, membership plans, schedules, bookings, attendance, payments, notifications, and reporting.

The domain boundaries are not yet fully understood and will evolve during development.

The project is developed initially by one developer and will be deployed as one Symfony application. There is currently no demonstrated need for independent deployment or scaling of individual business capabilities.

## Considered Options

### Unstructured Monolith

Build one Symfony application without explicit business-module boundaries.

Advantages:

* simple initial structure;
* low setup cost;
* easy access between all parts of the application.

Disadvantages:

* responsibilities can become mixed;
* business modules can become tightly coupled;
* extracting parts of the application later becomes difficult;
* architectural boundaries depend only on developer discipline.

### Modular Monolith

Build one Symfony application divided into explicit business modules with controlled dependencies.

Advantages:

* one application to develop, test, deploy, and monitor;
* transactions can remain local to one application and database;
* business boundaries can evolve without network communication;
* modules can later become candidates for extraction;
* lower operational complexity than microservices.

Disadvantages:

* modules cannot be deployed or scaled independently;
* poor discipline can still lead to hidden coupling;
* one failing application process can affect multiple modules;
* module boundaries require regular architectural review.

### Microservices

Create independently deployable services from the beginning.

Advantages:

* independent deployment and scaling;
* explicit network boundaries;
* different technologies can be selected for different services.

Disadvantages:

* business boundaries are not yet stable;
* introduces network failures and distributed transactions;
* requires message contracts, retries, idempotency, and observability from the beginning;
* significantly increases development and operational complexity;
* would solve problems that the project does not currently have.

## Decision

The project will start as a Symfony modular monolith.

The application will be deployed as one unit, while business capabilities will be separated into modules with explicit responsibilities and controlled dependencies.

Domain code should not depend directly on Symfony, Doctrine, Redis, RabbitMQ, Stripe, or other infrastructure technologies.

Module boundaries are initial hypotheses and may be changed when practical experience shows that the current design no longer supports the project effectively.

Microservices will not be introduced without a concrete operational or architectural need and a separate accepted ADR.

## Consequences

The project gains a simpler development and deployment model while still practising architectural boundaries.

Business operations that require strong consistency can initially use local database transactions.

The team must actively prevent direct and uncontrolled dependencies between modules.

The architecture must be reviewed as the domain and load requirements become clearer.

A future extraction of a Go or Python service must be justified by an identified responsibility, scaling requirement, technology-specific advantage, or operational need.
