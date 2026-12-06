<div class="warn">Management area for learning only. It has no login, so do not use it for real data.</div>
<div class="adminbar">
    <a href="{{ route('admin.dashboard') }}" class="{{ request()->is('admin') ? 'active' : '' }}">Dashboard</a>
    <a href="{{ route('admin.programs.index') }}" class="{{ request()->is('admin/programs*') ? 'active' : '' }}">Programs</a>
    <a href="{{ route('admin.teachers.index') }}" class="{{ request()->is('admin/teachers*') ? 'active' : '' }}">Teachers</a>
    <a href="{{ route('admin.facilities.index') }}" class="{{ request()->is('admin/facilities*') ? 'active' : '' }}">Facilities</a>
    <a href="{{ route('admin.activities.index') }}" class="{{ request()->is('admin/activities*') ? 'active' : '' }}">Activities</a>
    <a href="{{ route('admin.posts.index') }}" class="{{ request()->is('admin/posts*') ? 'active' : '' }}">Posts</a>
</div>
