# 8fold Quality Suite Contracts for PHP

Framework-agnostic PHP attributes, interfaces, traits, and enums for structural quality standards.

---

## Purpose

This package defines generic, framework-agnostic PHP attributes, interfaces, traits, and enums to establish structural expectations (such as class finality and method constraints) across codebases. It operates with zero runtime dependencies and can be adopted independently or alongside other 8fold Quality Suite packages. Canonical terms live in the [glossary](docs/glossary.md).

## Requirements

* PHP 8.5 or higher
* PSR-4 compliant autoloading

## Installation

Install the package as a core dependency:

```bash
composer require 8fold/php-efqs-contracts
```

## Usage

Import the attributes, interfaces, or traits directly into your PHP classes. Because the package has zero dependencies, it imposes no external runtime overhead on your application.

The `Eightfold\EfqsContracts\CanAccessThis` attribute is available for voluntary use: decorate a class, method, or property to declare that `$this` access is intentional in that scope. It is a marker only — no enforcement machinery accompanies it.

The `Eightfold\EfqsContracts\HasAccessToThis` attribute is likewise available for voluntary use: decorate a class, method, or property to declare that `$this` is available in that scope. The two attributes address different axes — `HasAccessToThis` states the *capability* (`$this` is bound here), while `CanAccessThis` states the *sanction* (`$this` use is permitted here, typically as an exemption under a convention that restricts it). It is a marker only — no enforcement machinery accompanies it.

---
