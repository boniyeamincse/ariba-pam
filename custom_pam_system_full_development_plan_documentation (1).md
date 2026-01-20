# Custom Privileged Access Management (PAM) System

**Author:** Boni Yeamin  
**Purpose:** Design & build a secure, enterprise-style PAM system using a multi-language architecture.

---

## 1. Overview
This document provides a **complete development plan and technical documentation** for building a custom PAM system. The system centralizes privileged access, enforces least privilege, records sessions, rotates credentials, and integrates with SIEM.

---

## 2. Objectives
- Centralize privileged access for all servers
- Eliminate shared passwords
- Enforce MFA & RBAC
- Record all privileged sessions
- Support Linux, Windows, Network Devices
- Provide audit & compliance reporting

---

## 3. Technology Stack (Language-Based)

### 3.1 Core Languages
| Layer | Language | Reason |
|-----|---------|-------|
| Access Plane (SSH/RDP Proxy) | **Go (Golang)** | High performance, strong crypto, static binary |
| Control Plane (API & Portal) | **PHP (Laravel)** | Fast development, RBAC, APIs |
| Automation & Rotation | **Python** | Easy scripting & orchestration |
| Windows Control | **PowerShell** | Native Windows admin |
| Mobile / Client App (Optional) | **Flutter (Dart)** | Cross-platform |

---

## 4. High-Level Architecture

```
User / Admin
    ↓ (MFA)
Laravel PAM API (PHP)
    ↓ (RBAC / Approval)
Go PAM Core (SSH/RDP Proxy)
    ↓ (Injected Credentials)
Target Systems (Linux / Windows / Network)
    ↓
Logs & Sessions → SIEM (Wazuh)
```

---

## 5. System Components

### 5.1 Control Plane – Laravel API
**Responsibilities:**
- Authentication (JWT / OAuth2)
- Role-Based Access Control (RBAC)
- Asset inventory (servers, devices)
- Access request & approval workflow
- Audit reporting

**Key Modules:**
- User Management
- Role & Permission Engine
- Server Inventory
- Access Requests
- Audit Logs

---

### 5.2 Access Plane – Go PAM Core
**Responsibilities:**
- SSH Proxy
- RDP Gateway
- Session recording
- Credential injection

**Features:**
- No password exposure
- Just-In-Time access
- Session replay support

---

### 5.3 Vault & Secrets Management (Go)
**Responsibilities:**
- Store encrypted credentials
- Automatic rotation
- Secure retrieval for access plane

**Encryption:**
- AES-256-GCM
- Master key from environment / HSM

---

### 5.4 Automation Layer – Python
**Responsibilities:**
- Password rotation jobs
- Server discovery
- Health checks
- Scheduled compliance scans

---

### 5.5 Windows Integration – PowerShell
**Responsibilities:**
- Local admin password reset
- Domain account management
- Windows audit collection

---

## 6. Database Design (Core Tables)

### 6.1 Users & Roles
```
users(id, name, email, mfa_secret)
roles(id, name)
permissions(id, name)
user_roles(user_id, role_id)
```

### 6.2 Assets & Credentials
```
servers(id, hostname, ip, os_type, environment)
credentials(id, server_id, username, encrypted_password)
```

### 6.3 Access Control
```
access_requests(id, user_id, server_id, duration, status)
sessions(id, user_id, server_id, start_time, end_time)
```

---

## 7. Security Controls

### 7.1 Mandatory Controls
- MFA for all PAM users
- TLS everywhere
- No direct SSH/RDP to servers
- Session recording enabled

### 7.2 Advanced Controls
- Just-In-Time access
- Time-based approval
- Command-level logging

---

## 8. 90-Day Development Roadmap (Detailed)

This roadmap assumes **1 main developer (you)** with basic Linux, PHP, and security knowledge. Time can be adjusted based on experience.

---

### 🗓️ Month 1 (Days 1–30): Foundation & Control Plane
**Goal:** Build identity, RBAC, inventory, and secure base.

#### Week 1 (Days 1–7): Environment & Design
- Finalize PAM architecture diagram
- Define threat model (insider, credential theft)
- Prepare lab:
  - 1 PAM VM (Ubuntu 22.04)
  - 2 Linux servers
  - 1 Windows server
- Harden PAM VM (firewall, SSH key-only)

**Deliverables:**
- Architecture diagram
- Threat model document

---

#### Week 2 (Days 8–14): Laravel Core (Auth & RBAC)
- Laravel API setup
- User authentication (JWT)
- Role & permission system
- MFA (TOTP) integration

**Deliverables:**
- Secure login
- Role-based access

---

#### Week 3 (Days 15–21): Asset & Credential Management
- Server inventory module
- Credential vault design
- AES-256 encryption for secrets
- Secure key handling (.env / KMS)

**Deliverables:**
- Encrypted credential storage
- Asset management UI/API

---

#### Week 4 (Days 22–30): Access Workflow
- Access request system
- Approval workflow (manager/admin)
- Time-based access logic
- Basic audit logs

**Deliverables:**
- Access approval flow
- Audit trail

---

### 🗓️ Month 2 (Days 31–60): Access Plane & Session Control
**Goal:** Build real PAM access (SSH/RDP) with logging.

---

#### Week 5 (Days 31–37): Go PAM Core – SSH Proxy
- Learn Go SSH basics
- Implement SSH proxy
- PAM-controlled SSH access
- Remove direct SSH to servers

**Deliverables:**
- Working SSH proxy

---

#### Week 6 (Days 38–44): Session Logging
- Command-level logging
- Session metadata (user, server, time)
- Store logs securely

**Deliverables:**
- Session logs per user/server

---

#### Week 7 (Days 45–51): Session Recording (Advanced)
- Keystroke capture
- Optional session replay format
- Session termination control

**Deliverables:**
- Recorded sessions

---

#### Week 8 (Days 52–60): Windows Access (RDP)
- RDP gateway concept
- FreeRDP integration
- Windows admin access via PAM

**Deliverables:**
- Controlled RDP access

---

### 🗓️ Month 3 (Days 61–90): Automation, SIEM & Hardening
**Goal:** Enterprise features & production readiness.

---

#### Week 9 (Days 61–67): Password Rotation
- Python rotation engine
- Linux root/admin rotation
- Windows local admin rotation
- Update vault automatically

**Deliverables:**
- Automated password rotation

---

#### Week 10 (Days 68–74): SIEM Integration
- Log normalization
- Forward logs to Wazuh
- PAM security alerts

**Deliverables:**
- PAM visibility in SIEM

---

#### Week 11 (Days 75–82): Security Hardening
- MFA enforcement everywhere
- Rate limiting
- TLS hardening
- Secure backup strategy

**Deliverables:**
- Hardened PAM platform

---

#### Week 12 (Days 83–90): Documentation & Demo
- Admin & user guides
- Incident response for PAM
- Compliance mapping (ISO/NIST)
- Final demo & test

**Deliverables:**
- Full documentation
- Production-ready PAM MVP

---


## 9. Logging & SIEM Integration

**Log Types:**
- Authentication logs
- Session logs
- Command logs

**Forward To:**
- Wazuh / ELK / Splunk

---

## 10. Compliance Mapping

| Standard | PAM Feature |
|-------|-------------|
| ISO 27001 | Access control, logging |
| PCI-DSS | Session recording |
| NIST | Least privilege |

---

## 11. Documentation Deliverables
- Architecture diagram
- Threat model
- Access workflow
- Incident response plan
- DR & backup plan

---

## 12. Outcome
After completion, this PAM system will:
- Secure all privileged access
- Provide full audit visibility
- Be enterprise-ready
- Demonstrate advanced security engineering skills

---

**Next Expansion Options:**
- Kubernetes access
- Cloud IAM integration
- Zero Trust network access

