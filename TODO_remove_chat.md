# TODO: Remove Customer Service Chat Feature - Return to Initial State

Status: **PLAN APPROVED** - User confirmed "ya". Proceed step-by-step.

## Breakdowned Steps from Approved Plan:

### 1. **Delete chat-specific files** (Priority 1)
   - [x] Delete `chat.php` 
   - [x] Delete `chat.js`
   - [x] Delete `admin_chats.php`
   - [x] Delete `TODO_chat.md`

### 2. **Edit auto_setup_tables.php** (DB tables removal)
   - [x] Remove chat_rooms CREATE TABLE block
   - [x] Remove chat_messages CREATE TABLE block
   - [x] Update success message (remove chat references)

### 3. **Edit config.php** (Remove helpers)
   - [x] Remove `getOrCreateChatRoom()` function
   - [x] Remove `getMessages()` function
   - [x] Remove `markMessagesRead()` function

### 4. **Edit dashboard.php** (UI + JS removal)
   - [x] Remove chat button after KARTU DIGITAL
   - [x] Remove entire `#chat-panel` div
   - [x] Remove admin `btn-chats` tab button
   - [x] Remove chat.js loading script

### 5. **Edit index.php** (Remove floating button)
   - [x] Remove floating `chat-toggle` button at end

### 6. **Edit login.php** (Remove floating button)
   - [x] Remove floating `chat-toggle` button at end

### 7. **Edit style.css** (Remove styles)
   - [x] Remove entire `/* ✅ NEW: Customer Service Chat Styles */` section

### 8. **Followup & Testing**
   - [ ] Run `http://localhost/LOGIN.PHP/auto_setup_tables.php` (verify no chat tables)
   - [ ] phpMyAdmin: DROP TABLE `chat_messages`, `chat_rooms` if exist
   - [ ] Test login → dashboard: no chat elements/errors
   - [ ] Update this TODO with completion marks
   - [ ] attempt_completion

**Next: Delete chat.php first, confirm success before next step.**
