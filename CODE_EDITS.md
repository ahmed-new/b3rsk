**Summary**
- Added an admin notifications system with database storage, broadcast delivery, optional email to Super Admins, and a new admin UI with toast popups.
- Expanded admin user creation to include phone, auto-generated passwords, and optional questionnaire answers captured at create time.
- Updated OTP flow routes and resend handling, plus improved phone display persistence and formatting in auth flows.
- Added broadcast configuration and routes to support real-time notifications.

**Files Added**
- `app/Http/Controllers/Admin/AdminNotificationController.php`
- `app/Notifications/AdminPanelNotification.php`
- `app/Notifications/NewUserRegisteredNotification.php`
- `config/broadcasting.php`
- `database/migrations/2026_02_12_091246_create_notifications_table.php`
- `resources/views/admin/notifications/index.blade.php`
- `resources/views/emails/admin_panel_notification.blade.php`
- `resources/views/emails/new_user_registered.blade.php`
- `routes/channels.php`

**Files Modified**
- `app/Exceptions/Handler.php`
- `app/Http/Controllers/Admin/AccountManagerUserController.php`
- `app/Http/Controllers/Admin/FinanceController.php`
- `app/Http/Controllers/Admin/UserController.php`
- `app/Http/Controllers/AuthCustomController.php`
- `app/Http/Controllers/ContactRequestController.php`
- `app/Http/Controllers/PaymentController.php`
- `app/Http/Controllers/QuestionnaireController.php`
- `resources/views/admin/users/create.blade.php`
- `resources/views/admin/users/index.blade.php`
- `resources/views/auth/start.blade.php`
- `resources/views/auth/verify-otp.blade.php`
- `resources/views/layouts/admin.blade.php`
- `resources/views/questionnaire/complete_registration.blade.php`
- `routes/web.php`

**Admin Notifications**
- `app/Notifications/AdminPanelNotification.php` adds a reusable notification with `database` and `broadcast` channels, plus optional `mail` delivery for Super Admins when `sendMail` is true.
- `app/Http/Controllers/Admin/AdminNotificationController.php` provides a paginated notifications index, an unread JSON endpoint, and a mark-as-read action.
- `resources/views/admin/notifications/index.blade.php` renders the notification list, shows metadata and questionnaire answers when present, and allows marking items as read.
- `resources/views/layouts/admin.blade.php` now includes a CSRF meta tag, a notifications sidebar link, toast UI styles, and a JS client that uses Pusher if configured, or falls back to polling `admin.notifications.unread` every 30s. It also adds `@stack('scripts')` so views can push scripts.
- `routes/web.php` adds admin notifications routes under `/admin/notifications` and enables broadcasting routes guarded by `auth:admin`.
- `routes/channels.php` authorizes the private channel `App.Models.Admin.{id}` for notifications.
- `database/migrations/2026_02_12_091246_create_notifications_table.php` creates the `notifications` table.

Controllers that now send admin notifications:
- `app/Http/Controllers/Admin/UserController.php` (create/update/role change/delete/assign account manager)
- `app/Http/Controllers/Admin/AccountManagerUserController.php` (account manager create/update)
- `app/Http/Controllers/Admin/FinanceController.php` (accept/reject payment requests)
- `app/Http/Controllers/PaymentController.php` (payment request submitted)
- `app/Http/Controllers/ContactRequestController.php` (new contact request and status update)
- `app/Http/Controllers/QuestionnaireController.php` (questionnaire completion)

**User Management**
- `app/Http/Controllers/Admin/UserController.php` now loads questionnaire questions by role, requires `phone`, auto-generates a random password, and stores questionnaire answers when provided. It also emits notifications for create/update/delete and role changes.
- `resources/views/admin/users/create.blade.php` was redesigned with a grid layout, adds a phone input, removes password fields, and renders questionnaire questions with support for radio/select/checkbox/textarea/text inputs. It also includes an extra open-text input that appears for specific options and a role switcher that reloads questions via `type` query param.
- `resources/views/admin/users/index.blade.php` adds a button to create a user via the questionnaire flow.

**Questionnaire And Registration**
- `app/Http/Controllers/QuestionnaireController.php` exposes `loadDynamicOptions` publicly so admin user creation can reuse dynamic options.
- `postCompleteRegistration` now collects questionnaire answers and includes them in the admin notification meta payload.
- `postCompleteRegistration` saves `regphone_display` in session so the UI can re-display the exact phone string the user typed.
- `resources/views/questionnaire/complete_registration.blade.php` switches intl-tel input to `nationalMode: true`.

**Auth And OTP**
- `app/Exceptions/Handler.php` and `app/Http/Controllers/AuthCustomController.php` now redirect missing/expired user sessions to `route('login')` instead of `custom.login`.
- `resources/views/auth/verify-otp.blade.php` points to the new OTP routes and uses POST + CSRF for resend.
- `routes/web.php` adds OTP routes: `otp.verify.form`, `otp.verify`, `otp.resend`.
- `resources/views/auth/start.blade.php` uses `@json` for session values, preserves `regphone_display`, and improves phone initialization by calling `iti.setNumber(regPhone)` when available. It also sets `nationalMode: true`.

**Contact And Payments**
- `app/Http/Controllers/ContactRequestController.php` emits admin notifications on new requests and status changes.
- `app/Http/Controllers/PaymentController.php` emits admin notifications on new payment requests.
- `app/Http/Controllers/Admin/FinanceController.php` emits admin notifications when requests are accepted or rejected.

**Infra And Config**
- `config/broadcasting.php` added with a default `null` connection and a Pusher connection for real-time notifications.
- `routes/web.php` registers broadcast routes with `auth:admin` middleware.

**Notes And Risks**
- Several Arabic strings appear re-encoded (mojibake) after edits; verify file encoding is UTF-8 to avoid corrupted UI text. Affected files: `app/Http/Controllers/Admin/AccountManagerUserController.php`, `app/Http/Controllers/ContactRequestController.php`, `app/Http/Controllers/Admin/AdminNotificationController.php`, `app/Notifications/NewUserRegisteredNotification.php`, `resources/views/admin/notifications/index.blade.php`, `resources/views/emails/admin_panel_notification.blade.php`, `resources/views/emails/new_user_registered.blade.php`.
- `app/Http/Controllers/Admin/UserController.php` auto-generates a password but does not communicate it to the user; confirm the intended login/onboarding path.
- `NewUserRegisteredNotification` exists but is not referenced in code; confirm if it should be wired or removed.
- `route('login')` is now used in user auth redirects; verify it resolves to the correct login page for end users.
- Run the notifications migration and configure broadcast credentials if real-time delivery is required.

**Testing**
- Tests not run (not requested).
