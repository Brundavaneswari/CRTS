# CLASS DIAGRAM

This class diagram is a simplified UML-style representation of the main CRTS entities.

## Diagram File

- `CLASS_DIAGRAM.svg`

## Main Classes

- `Account`
- `User`
- `Admin`
- `Staff`
- `Complaint`
- `ComplaintCategory`
- `PriorityLevel`
- `ComplaintStatus`
- `ComplaintUpdate`
- `Feedback`
- `Notification`

## Notes

- `User`, `Admin`, and `Staff` inherit common properties from `Account`.
- `Complaint` is the central class and is associated with category, priority, status, updates, and feedback.
- `Admin` manages complaints and assignments.
- `Staff` updates complaint progress and resolution.
- `Notification` is used to inform users, admins, and staff about system events.
