// app/Models/Role.php
public function permissions()
{
return $this->belongsToMany(Permission::class, 'role_permission');
}

// app/Models/User.php
public function roles()
{
return $this->belongsToMany(Role::class, 'user_role');
}

// Para obtener todos los permisos de un usuario a través de sus roles
public function getAllPermissions()
{
return $this->roles()->with('permissions')->get()
->pluck('permissions')->flatten()->unique('id');
}