# FTOET Website.

Một dự án web dành cho cộng đồng game thủ, giúp kết nối người chơi, quản lý đội hình và tổ chức đăng ký các giải đấu E-sports nghiệp dư.
## Tính năng nổi bật (Features)
* **Xác thực bảo mật:** Đăng ký, đăng nhập và bảo mật API bằng Laravel Sanctum.
* **Hồ sơ Game thủ (Game Profiles):** Lưu trữ thông tin In-game, mức Rank (Radiant, Challenger...) và Vai trò (Role) theo từng tựa game cụ thể (Valorant, Minecraft...).
* **Quản lý Đội hình (Team Management):** * Tạo đội mới.
    * Thành viên xin gia nhập hoặc rời đội.
    * Đội trưởng có quyền giải tán đội.
* **Hệ thống Giải đấu (Tournaments):**
    * Hiển thị danh sách các giải đấu đang diễn ra.
    * Đội trưởng đại diện team đăng ký tham gia giải đấu.

```
example-app
├─ .editorconfig
├─ .npmrc
├─ .prettierignore
├─ .prettierrc
├─ app
│  ├─ Actions
│  │  └─ Fortify
│  │     ├─ CreateNewUser.php
│  │     └─ ResetUserPassword.php
│  ├─ Concerns
│  │  ├─ PasswordValidationRules.php
│  │  └─ ProfileValidationRules.php
│  ├─ Http
│  │  ├─ Controllers
│  │  │  ├─ Api
│  │  │  │  ├─ AuthController.php
│  │  │  │  ├─ GameProfileController.php
│  │  │  │  ├─ TeamController.php
│  │  │  │  └─ TournamentController.php
│  │  │  ├─ Controller.php
│  │  │  ├─ Settings
│  │  │  │  ├─ ProfileController.php
│  │  │  │  └─ SecurityController.php
│  │  │  └─ Web
│  │  │     └─ EsportsController.php
│  │  ├─ Middleware
│  │  │  ├─ HandleAppearance.php
│  │  │  └─ HandleInertiaRequests.php
│  │  └─ Requests
│  │     └─ Settings
│  │        ├─ PasswordUpdateRequest.php
│  │        ├─ ProfileDeleteRequest.php
│  │        ├─ ProfileUpdateRequest.php
│  │        └─ TwoFactorAuthenticationRequest.php
│  ├─ Models
│  │  ├─ Game.php
│  │  ├─ GameProfile.php
│  │  ├─ Team.php
│  │  ├─ TeamMember.php
│  │  ├─ Tournament.php
│  │  ├─ TournamentMatch.php
│  │  └─ User.php
│  └─ Providers
│     ├─ AppServiceProvider.php
│     └─ FortifyServiceProvider.php
├─ artisan
├─ bootstrap
│  ├─ app.php
│  ├─ cache
│  │  ├─ packages.php
│  │  └─ services.php
│  └─ providers.php
├─ components.json
├─ composer.json
├─ composer.lock
├─ config
│  ├─ app.php
│  ├─ auth.php
│  ├─ cache.php
│  ├─ database.php
│  ├─ filesystems.php
│  ├─ fortify.php
│  ├─ inertia.php
│  ├─ logging.php
│  ├─ mail.php
│  ├─ queue.php
│  ├─ sanctum.php
│  ├─ services.php
│  └─ session.php
├─ database
│  ├─ database.sqlite
│  ├─ factories
│  │  └─ UserFactory.php
│  ├─ migrations
│  │  ├─ 0001_01_01_000000_create_users_table.php
│  │  ├─ 0001_01_01_000001_create_cache_table.php
│  │  ├─ 2025_08_14_170933_add_two_factor_columns_to_users_table.php
│  │  ├─ 2026_03_18_204944_create_game_profiles_table.php
│  │  ├─ 2026_03_18_205636_create_games_table.php
│  │  ├─ 2026_03_18_205642_create_teams_table.php
│  │  ├─ 2026_03_18_205651_create_team_members_table.php
│  │  ├─ 2026_03_18_205652_create_tournaments_table.php
│  │  ├─ 2026_03_18_205652_create_tournament_matches_table.php
│  │  └─ 2026_03_18_210615_create_personal_access_tokens_table.php
│  └─ seeders
│     └─ DatabaseSeeder.php
├─ eslint.config.js
├─ package-lock.json
├─ package.json
├─ phpunit.xml
├─ pint.json
├─ public
│  ├─ .htaccess
│  ├─ apple-touch-icon.png
│  ├─ favicon.ico
│  ├─ favicon.svg
│  ├─ index.php
│  └─ robots.txt
├─ resources
│  ├─ css
│  │  └─ app.css
│  ├─ js
│  │  ├─ app.tsx
│  │  ├─ components
│  │  │  ├─ alert-error.tsx
│  │  │  ├─ app-content.tsx
│  │  │  ├─ app-header.tsx
│  │  │  ├─ app-logo-icon.tsx
│  │  │  ├─ app-logo.tsx
│  │  │  ├─ app-shell.tsx
│  │  │  ├─ app-sidebar-header.tsx
│  │  │  ├─ app-sidebar.tsx
│  │  │  ├─ appearance-tabs.tsx
│  │  │  ├─ breadcrumbs.tsx
│  │  │  ├─ delete-user.tsx
│  │  │  ├─ heading.tsx
│  │  │  ├─ input-error.tsx
│  │  │  ├─ nav-footer.tsx
│  │  │  ├─ nav-main.tsx
│  │  │  ├─ nav-user.tsx
│  │  │  ├─ password-input.tsx
│  │  │  ├─ text-link.tsx
│  │  │  ├─ two-factor-recovery-codes.tsx
│  │  │  ├─ two-factor-setup-modal.tsx
│  │  │  ├─ ui
│  │  │  │  ├─ alert.tsx
│  │  │  │  ├─ avatar.tsx
│  │  │  │  ├─ badge.tsx
│  │  │  │  ├─ breadcrumb.tsx
│  │  │  │  ├─ button.tsx
│  │  │  │  ├─ card.tsx
│  │  │  │  ├─ checkbox.tsx
│  │  │  │  ├─ collapsible.tsx
│  │  │  │  ├─ dialog.tsx
│  │  │  │  ├─ dropdown-menu.tsx
│  │  │  │  ├─ icon.tsx
│  │  │  │  ├─ input-otp.tsx
│  │  │  │  ├─ input.tsx
│  │  │  │  ├─ label.tsx
│  │  │  │  ├─ navigation-menu.tsx
│  │  │  │  ├─ placeholder-pattern.tsx
│  │  │  │  ├─ select.tsx
│  │  │  │  ├─ separator.tsx
│  │  │  │  ├─ sheet.tsx
│  │  │  │  ├─ sidebar.tsx
│  │  │  │  ├─ skeleton.tsx
│  │  │  │  ├─ spinner.tsx
│  │  │  │  ├─ toggle-group.tsx
│  │  │  │  ├─ toggle.tsx
│  │  │  │  └─ tooltip.tsx
│  │  │  ├─ user-info.tsx
│  │  │  └─ user-menu-content.tsx
│  │  ├─ hooks
│  │  │  ├─ use-appearance.tsx
│  │  │  ├─ use-clipboard.ts
│  │  │  ├─ use-current-url.ts
│  │  │  ├─ use-initials.tsx
│  │  │  ├─ use-mobile-navigation.ts
│  │  │  ├─ use-mobile.tsx
│  │  │  └─ use-two-factor-auth.ts
│  │  ├─ layouts
│  │  │  ├─ app
│  │  │  │  ├─ app-header-layout.tsx
│  │  │  │  └─ app-sidebar-layout.tsx
│  │  │  ├─ app-layout.tsx
│  │  │  ├─ auth
│  │  │  │  ├─ auth-card-layout.tsx
│  │  │  │  ├─ auth-simple-layout.tsx
│  │  │  │  └─ auth-split-layout.tsx
│  │  │  ├─ auth-layout.tsx
│  │  │  └─ settings
│  │  │     └─ layout.tsx
│  │  ├─ lib
│  │  │  └─ utils.ts
│  │  ├─ pages
│  │  │  ├─ auth
│  │  │  │  ├─ confirm-password.tsx
│  │  │  │  ├─ forgot-password.tsx
│  │  │  │  ├─ login.tsx
│  │  │  │  ├─ register.tsx
│  │  │  │  ├─ reset-password.tsx
│  │  │  │  ├─ two-factor-challenge.tsx
│  │  │  │  └─ verify-email.tsx
│  │  │  ├─ dashboard.tsx
│  │  │  ├─ settings
│  │  │  │  ├─ appearance.tsx
│  │  │  │  ├─ profile.tsx
│  │  │  │  └─ security.tsx
│  │  │  ├─ TournamentList.jsx
│  │  │  └─ welcome.tsx
│  │  ├─ ssr.tsx
│  │  └─ types
│  │     ├─ auth.ts
│  │     ├─ global.d.ts
│  │     ├─ index.ts
│  │     ├─ navigation.ts
│  │     ├─ ui.ts
│  │     └─ vite-env.d.ts
│  └─ views
│     └─ app.blade.php
├─ routes
│  ├─ api.php
│  ├─ console.php
│  ├─ settings.php
│  └─ web.php
├─ storage
│  ├─ app
│  │  ├─ private
│  │  └─ public
│  ├─ framework
│  │  ├─ cache
│  │  │  └─ data
│  │  ├─ sessions
│  │  ├─ testing
│  │  └─ views
│  │     ├─ 020c675dfabae32eeb0cf3a1ef947d1c.php
│  │     ├─ 08ec60a5006b37196d28df9de533e33c.php
│  │     ├─ 0f5281fba7ff38d13918900ad99cb171.php
│  │     ├─ 21d0d800de559947d3dab916abad0f8e.php
│  │     ├─ 23d9bca1d9a43532b9aec2c40e7849e9.php
│  │     ├─ 2959b2451c62b6bcf97b9b971369da78.php
│  │     ├─ 3075a45cca72d3ddf1e66fe64646968b.php
│  │     ├─ 3380b9d6214399adf9bb7ef51da6ec97.php
│  │     ├─ 3a0d25031af1adb82b650c3d1de90171.php
│  │     ├─ 3c62584e711776c7309ef5e2e2c45e36.php
│  │     ├─ 40b3e97553e77393b7ba87580783d0e4.php
│  │     ├─ 41cecb22b3fb2b0e52c734de882383e0.php
│  │     ├─ 43522b02a158cf383228aaf66c7b78e2.php
│  │     ├─ 46daf2ee7df7a63fcb6324b7a0f45f50.php
│  │     ├─ 4e30b5dba961b806564b679b2379d5d7.php
│  │     ├─ 4e6efe31e4c1462488ba6debe2b63517.php
│  │     ├─ 5e2a7ac171c9be4ee1db36d474a50f95.php
│  │     ├─ 63db988b0007522a55a9322da62adcf2.php
│  │     ├─ 63f7e36f3fa75a0289089753a859271a.php
│  │     ├─ 649009a769da0459b7f318606f06d5fe.php
│  │     ├─ 66293bb4fa3c4aec0e9c1debc065653a.php
│  │     ├─ 67e67d7fe9ef875551f835bc5474b04c.php
│  │     ├─ 69adfb98dbd57544519fb6aa1a0ee196.php
│  │     ├─ 6a799a7e2280e7b91dab159927d54e90.php
│  │     ├─ 6cb122a68823e8c5a1da56be954b1572.php
│  │     ├─ 79f7f1a38efdeef8706dfe0f7274fad5.php
│  │     ├─ 86960a33990c5c1034971940e6bfce6a.php
│  │     ├─ 8d68aa8b5c9031fd31248d1d1f776b63.php
│  │     ├─ 91d24721affda203e426764ee495bb03.php
│  │     ├─ 943a4270650558759436b4a165ce28fe.php
│  │     ├─ 956f3e620a7b94e72d0dd2949c4a1041.php
│  │     ├─ 9610362b23b7b78dafddecf935a2108a.php
│  │     ├─ 9788dc5c277367908b83709a01d3dae7.php
│  │     ├─ 9a52711ac600a92f1e324eee2eb497c7.php
│  │     ├─ 9bd69e45e4e2ab7a9d3e99165e7ecbae.php
│  │     ├─ a8388032992c10e6ada65a3fae14ee6e.php
│  │     ├─ a972579c2adf78baef72ae2b7b218c16.php
│  │     ├─ b38870fdb4d25a4ade32b546de53866b.php
│  │     ├─ bbcf71b03a2aa71ae6650469ae69aefc.php
│  │     ├─ c6cd392982b14e1f4e9cd665bac4680d.php
│  │     ├─ df2d26042a210fd9c970396815277fc0.php
│  │     ├─ e0573792dbb809021e94c7cbcaf631e3.php
│  │     ├─ e4380ed3f921cd2cbbad9ce2d9be8ca0.php
│  │     ├─ e76bdd0bf68453b235db9ae62c409d3c.php
│  │     ├─ eb876e44bb7214fdc34bb2b3c4d1aa83.php
│  │     └─ f38a43df87ec967758f4c71eeadb1c5c.php
│  └─ logs
│     └─ laravel.log
├─ tests
│  ├─ Feature
│  │  ├─ Auth
│  │  │  ├─ AuthenticationTest.php
│  │  │  ├─ EmailVerificationTest.php
│  │  │  ├─ PasswordConfirmationTest.php
│  │  │  ├─ PasswordResetTest.php
│  │  │  ├─ RegistrationTest.php
│  │  │  ├─ TwoFactorChallengeTest.php
│  │  │  └─ VerificationNotificationTest.php
│  │  ├─ DashboardTest.php
│  │  ├─ ExampleTest.php
│  │  └─ Settings
│  │     ├─ ProfileUpdateTest.php
│  │     └─ SecurityTest.php
│  ├─ TestCase.php
│  └─ Unit
│     └─ ExampleTest.php
├─ tsconfig.json
└─ vite.config.ts

```