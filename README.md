# Fitness Club Platform

A production-like learning project for managing fitness clubs and fitness club networks.

The project is intended to demonstrate not only Symfony development, but also architecture, infrastructure, testing, security, deployment, and system design decisions.

## Project Goals

* Build a commercial-style backend with Symfony 8 and PHP 8.4+.
* Learn to design and evolve a modular application.
* Practise Docker, PostgreSQL, Redis, RabbitMQ, Traefik, Git, and CI/CD.
* Apply DDD, SOLID, GRASP, and appropriate design patterns.
* Understand transactions, concurrency, caching, asynchronous processing, monitoring, and deployment.
* Document important architectural decisions and trade-offs.

## MVP Scope

The first version will support:

* fitness club organizations and branches;
* employees, trainers, and members;
* membership plans and member subscriptions;
* group and individual training sessions;
* schedules and capacity limits;
* bookings and waiting lists;
* cancellations and attendance tracking;
* role-based and context-dependent access control;
* audit of important business actions;
* a REST API with automated tests.

## Planned Later

After the Symfony MVP, the project may be extended with:

* Stripe payment integration;
* Google Calendar integration;
* external notification providers;
* a React and TypeScript frontend;
* a Go check-in and realtime service;
* a Python analytics and AI service;
* Prometheus, Grafana, and extended observability.

These technologies will be introduced only when the project has a concrete need for them.

## Architecture

The application starts as a Symfony modular monolith.

See:

* [`docs/architecture/decisions/0001-modular-monolith.md`](docs/architecture/decisions/0001-modular-monolith.md)

## Current Status

Sprint 0 — project bootstrap and development environment preparation.

