<?php
// database/seeders/RolesAndPermissionsSeeder.php

namespace Database\Seeders;

use App\Models\User; // Make sure to import your User model
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run()
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Permissions for Patients
        $permission_create_patients = Permission::create(['name' => 'create patients']);
        $permission_edit_patients = Permission::create(['name' => 'edit patients']);
        $permission_delete_patients = Permission::create(['name' => 'delete patients']);
        $permission_view_patients = Permission::create(['name' => 'view patients']);

        // Permissions for Hospitalizations
        $permission_create_hospitalizations = Permission::create(['name' => 'create hospitalizations']);
        $permission_edit_hospitalizations = Permission::create(['name' => 'edit hospitalizations']);
        $permission_delete_hospitalizations = Permission::create(['name' => 'delete hospitalizations']);
        $permission_view_hospitalizations = Permission::create(['name' => 'view hospitalizations']);

        // Permissions for Appointments
        $permission_create_appointments = Permission::create(['name' => 'create appointments']);
        $permission_edit_appointments = Permission::create(['name' => 'edit appointments']);
        $permission_delete_appointments = Permission::create(['name' => 'delete appointments']);
        $permission_view_appointments = Permission::create(['name' => 'view appointments']);


        // Create Roles
        $role_admin = Role::create(['name' => 'admin']);
        $role_doctor = Role::create(['name' => 'doctor']);
        $role_nurse = Role::create(['name' => 'nurse']);
        $role_receptionist = Role::create(['name' => 'receptionist']);
        $role_patient = Role::create(['name' => 'patient']); // If patients can manage their own appointments

        // Assign Permissions to Roles (Examples - customize these)
        $role_admin->givePermissionTo(Permission::all()); // Admin has all permissions

        $role_doctor->givePermissionTo([
            $permission_view_patients,
            $permission_create_hospitalizations,
            $permission_edit_hospitalizations,
            $permission_view_hospitalizations,
            $permission_create_appointments,
            $permission_edit_appointments,
            $permission_view_appointments,
        ]);

        $role_nurse->givePermissionTo([
            $permission_view_patients,
            $permission_view_hospitalizations,
            $permission_view_appointments,
            $permission_create_appointments, // Nurses might schedule appointments
        ]);

        $role_receptionist->givePermissionTo([
            $permission_create_patients,
            $permission_edit_patients,
            $permission_view_patients,
            $permission_create_appointments,
            $permission_edit_appointments,
            $permission_view_appointments,
        ]);

        $role_patient->givePermissionTo([
            $permission_view_appointments, // Patients can view their own appointments
            $permission_create_appointments, // Patients can create their own appointments
            $permission_edit_appointments, // Patients can edit their own appointments
        ]);

        // Create Users and Assign Roles (Example)
        $user_admin = User::create([
            'name' => 'Admin User',
            'email' => 'embarki1988@gmail.com',
            'password' => Hash::make('1234'),
        ]);
        $user_admin->assignRole($role_admin);

        // ... create other users (doctors, nurses, etc.) and assign roles
    }
}
