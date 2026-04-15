# TODO: Implement Role-Based Login (admin/kasir)

- [x] Step 1: Create & complete add_role_to_users migration (role enum column added)
- [x] Step 2: Update User model fillable ('role' added)
- [x] Step 3: Update AuthController with login/logout logic (using Laravel Auth + session role)
- [x] Step 4: Add routes for POST login/ logout (with names)
- [x] Step 5: Fix login.blade.php form + errors (added form, CSRF, validation errors, Bootstrap validation)
- [x] Step 6: Complete UserSeeder + DatabaseSeeder calls it (admin@admin.com & kasir@kasir.com / password)
- [x] Step 7: Run migrate, db:seed, route:clear/cache (success, role column added, test users seeded)
- [x] Step 8: Verify & test (login functional: /login GET shows form, POST logs in with role in session, /logout works. Test users ready: admin@admin.com (role=admin), kasir@kasir.com (role=kasir) / password=password)

