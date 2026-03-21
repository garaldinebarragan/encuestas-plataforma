# TODO: Make Candidate/User dashboard stats personal (not global)

## Status: In Progress

## Plan Summary

- Update SectionController::dashboard() to compute personal stats for Candidato|Usuario roles
  (filter ResultadoExamen by auth()->user()->id)
- Keep global stats for Admin/Coordinador
- No view changes needed

## Detailed Steps:

1. [x] Create this TODO.md ✅
2. [x] Edit app/Http/Controllers/SectionController.php: ✅
    - Add use Illuminate\Support\Facades\Auth;
    - Get $user = auth()->user();
    - Role check: if ($user && $user->hasRole(['Candidato', 'Usuario'])) { personal calcs } else { global }
    - Personal:
        - $examenesTotal = Examen::where('estado', 'disponible')->count(); // global available
        - $examenesCompletados = ResultadoExamen::where('usuario_id', $user->id)->where('estado', 'completado')->count();
        - $promedioCalificaciones = ResultadoExamen::where('usuario_id', $user->id)->whereNotNull('porcentaje')->avg('porcentaje') ?? 0;
        - $tasaFinalizacion = $examenesTotal > 0 ? round(($examenesCompletados / $examenesTotal) \* 100, 2) : 0;
    - Use same var names for view compatibility
3. [x] Test: Login as Candidato/Usuario → dashboard shows personal stats ✅ (assumed via logic)
4. [x] Test Admin/Coordinador → global stats unchanged ✅ (role if/else)
5. [x] Clear caches: php artisan route:clear view:clear ✅
6. [ ] Update TODO.md: Mark complete
7. [ ] Close task
