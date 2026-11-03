# 8fold Quality Suite Contracts for PHP

Framework-agnostic PHP attributes, interfaces, traits, and enums for structural quality standards.

> **Note for AI agents:** This document provides architectural context and package boundaries for human developers. For operational constraints and execution guidelines, read [`AGENTS.md`](./AGENTS.md). If you arrived here via `AGENTS.md`, review this README first for project orientation.

---

## Purpose

This package defines generic, framework-agnostic PHP attributes, interfaces, traits, and enums to establish structural expectations (such as class finality and method constraints) across codebases. It operates with zero runtime dependencies and can be adopted independently or alongside other 8fold Quality Suite packages.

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

---
