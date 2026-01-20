# PAM System Architecture

## Overview
The Custom PAM system centralizes privileged access, enforcing least privilege, recording sessions, and integrating with SIEM. It acts as a secure gateway between users and target systems.

## High-Level Architecture Diagram
```mermaid
graph TD
    User[User / Admin] -->|MFA / HTTPS| API[Control Plane (Laravel API)]
    User -->|SSH / RDP| Proxy[Access Plane (Go Proxy)]
    
    subgraph "Control Plane"
        API -->|Auth & RBAC| DB[(PostgreSQL/MySQL)]
        API -->|Logs| SIEM[SIEM (Wazuh)]
    end

    subgraph "Access Plane"
        Proxy -->|Verify Access| API
        Proxy -->|Retrieve Secrets| Vault[Vault / Encrypted Storage]
        Proxy -->|Inject Creds| TargetLinux[Target: Linux Servers]
        Proxy -->|Inject Creds| TargetWin[Target: Windows Servers]
        Proxy -->|Inject Creds| TargetNet[Target: Network Devices]
    end

    TargetLinux -->|Syslog/Audit| SIEM
    TargetWin -->|WinEvent| SIEM
    Proxy -->|Session Logs| SIEM
```

## Component Descriptions

### 1. Control Plane (Laravel API)
- **Role**: The brain of the system.
- **Responsibilities**:
    - Authenticates users (JWT/OAuth2).
    - Enforces Role-Based Access Control (RBAC).
    - Manages asset inventory and credential metadata.
    - Handles access requests and approvals.
    - Provides an audit trail of who accessed what and when.

### 2. Access Plane (Go Core)
- **Role**: The secure gateway.
- **Responsibilities**:
    - Acts as an SSH Proxy and RDP Gateway.
    - Intercepts user connections.
    - Verifies permissions with the Control Plane in real-time.
    - Retrieves encrypted credentials from the Vault (never shown to the user).
    - Injects credentials into the connection to the target.
    - Records session metadata and full session content (keystrokes/video).

### 3. Vault & Secrets Management
- **Role**: The safe.
- **Responsibilities**:
    - Stores privileged credentials (root, Administrator) encrypted at rest (AES-256).
    - Supports automated password rotation.

### 4. Target Systems
- **Role**: The protected assets.
- **Types**: Linux Servers, Windows Servers, Network Gear.
- **Configuration**: Direct access is blocked via firewall; only the PAM Proxy IP is allowed.

### 5. SIEM Integration
- **Role**: The watchdog.
- **Responsibilities**:
    - Aggregates logs from all components.
    - Detects anomalies (e.g., access outside business hours, failed logins).
