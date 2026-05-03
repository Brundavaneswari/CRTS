# LEVEL 1 DATA FLOW DIAGRAM

This Level 1 Data Flow Diagram (DFD) represents the major data movements inside the Complaint Registration and Tracking System (CRTS).

## Diagram File

- `LEVEL1_DFD.svg`

## Main External Entities

- `User`
- `Admin`
- `Staff`

## Main Processes

- `1.0 Authentication & Profile Management`
- `2.0 Complaint Registration & Tracking`
- `3.0 Complaint Assignment & Status Update`
- `4.0 Notifications, Feedback & Reports`

## Data Stores

- `D1 Users / Admins / Staff`
- `D2 Complaints Database`
- `D3 Updates / Notifications / Feedback`

## Flow Summary

- The `User` sends registration, login, profile, and complaint details to the system.
- The `Admin` monitors complaints, manages users, and assigns complaints to staff.
- The `Staff` receives assigned complaints and submits status updates or resolution notes.
- The system reads and writes account data through `D1`.
- Complaint details are stored in `D2`.
- Complaint updates, notifications, and feedback records are stored in `D3`.
- The system sends notifications, status information, and report outputs back to users, admins, and staff.
