# Threat Model for Custom PAM System

## Objective
To identify potential security risks to the PAM system and define mitigations to ensure it remains a trusted security control.

## Assessment Scope
- **Assets**: Privileged credentials (highest value), Audit logs, System configuration.
- **Interfaces**: Web API (HTTPS), SSH Proxy (Port 22/2222), RDP Gateway (Port 3389).
- **Actors**: Administrators, Privileged Users, External Attackers, Insider Threats.

## STRIDE Analysis

### 1. Spoofing Identity
* **Threat**: An attacker impersonates an admin to gain access to the PAM control plane.
* **Mitigation**:
    - **MFA (Multi-Factor Authentication)** enforced for all users.
    - Strict session timeouts.
    - Mutual TLS (mTLS) for internal component communication (Control Plane <-> Access Plane).

### 2. Tampering with Data
* **Threat**: An attacker modifies logs to hide their tracks or alters access policies to grant themselves permissions.
* **Mitigation**:
    - **Immutable Logs**: Ship logs immediately to an external SIEM (Wazuh) that is read-only for PAM admins.
    - Database integrity montoring.
    - Code signing for the Access Plane binaries.

### 3. Repudiation
* **Threat**: A user performs a malicious action on a target server and denies it.
* **Mitigation**:
    - **Full Session Recording**: Screen/terminal capture of the entire session.
    - **Strong Attribution**: Every session is cryptographically linked to a specific PAM user, not just a generic 'root' account on the target.

### 4. Information Disclosure
* **Threat**: Leaking of stored passwords or session data.
* **Mitigation**:
    - **Encryption At Rest**: AES-256 encryption for all stored credentials. Keys stored separately (e.g., env vars, KMS, HSM).
    - **Encryption In Transit**: All traffic over TLS 1.2/1.3 or SSH.
    - **Memory Safety**: Use Go for the Access Plane to prevent buffer overruns; scrub memory after credential use.

### 5. Denial of Service (DoS)
* **Threat**: Flooding the PAM proxy to prevent legitimate admins from accessing servers during an outage.
* **Mitigation**:
    - **Rate Limiting**: Throttling on API and Login endpoints.
    - **High Availability**: Design for active-passive or active-active clustering (future phase).
    - **Break-glass Mechanism**: A physical or highly secured separate account/method for emergency access if PAM is down.

### 6. Elevation of Privilege
* **Threat**: A standard user exploits a bug to gain Admin rights within PAM.
* **Mitigation**:
    - **RBAC**: Strict role definitions.
    - **Least Privilege**: The PAM service itself runs as a non-root user on the OS.
    - Regular code reviews and dependency updates.

## Critical Attack Vectors & Defenses

| Attack Vector | Defense Strategy |
| :--- | :--- |
| **Compromised PAM Admin Workstation** | MFA, IP allow-listing for admin console, short session tokens. |
| **Database Dump** | Field-level encryption for passwords; database is useless without the application encryption key. |
| **Insider Threat (The "Rogue Admin")** | "Four-eyes" principle (approval required for critical actions), real-time alerting on high-risk command execution. |
