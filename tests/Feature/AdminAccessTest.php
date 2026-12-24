<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Route as RoutingRoute;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Spatie\Permission\Exceptions\UnauthorizedException;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/**
 * Contrôle d'accès de l'espace /admin.
 *
 * Ces tests n'utilisent volontairement pas la base de données :
 * phpunit.xml pointe sur la base du fichier .env.
 */
class AdminAccessTest extends TestCase
{
    /** Seules routes admin.* accessibles à tout utilisateur connecté. */
    private const OUVERTES_A_TOUS = [
        'admin.dashboard',
        'admin.dashboard.chart-data',
        'admin.profile.edit',
        'admin.profile.update',
        'admin.profile.destroy',
        'admin.parametres.public',
        'admin.inscription.create',
        'admin.inscription.inscriptionforme',
        'admin.inscription.show',
        'admin.inscription.store',
        'admin.inscription.piece.store',
        'admin.inscription.piece.telecharger',
        'admin.inscription.piece.destroy',
        'admin.inscription.piece.update',
        'admin.profile.password.edit',
        'admin.profile.password.update',
        'admin.informations.consulter',
        'admin.informations.fichier',
        // Accès vérifié par IdeePolicy
        'admin.idees.index',
        'admin.idees.create',
        'admin.idees.store',
        'admin.idees.edit',
        'admin.idees.update',
        'admin.idees.destroy',
        'admin.idees-direction.index',
        'admin.idees-direction.show',
        'admin.idees-direction.update',
    ];

    /** Routes supplémentaires propres à un rôle. */
    private const PROPRES_AU_ROLE = [
        'user' => [
            'admin.formations.index',
            'admin.formations.show',
            'admin.sessions-formation.index',
            'admin.mes-temoignages.index',
            'admin.mes-temoignages.create',
            'admin.mes-temoignages.store',
            'admin.mes-temoignages.edit',
            'admin.mes-temoignages.update',
            'admin.mes-temoignages.destroy',
        ],
        'enseignant' => [
            'admin.enseignant.notes.index',
            'admin.enseignant.notes.create',
            'admin.enseignant.notes.store',
            'admin.enseignant.notes.telecharger',
            'admin.enseignant.notes.destroy',
        ],
    ];

    private const RESERVEES_ADMIN = ['admin.user.', 'admin.role.', 'admin.permission.'];

    private const PERSONNEL = ['super-admin', 'admin', 'dg', 'sg', 'se', 'sc'];

    private function utilisateur(string $role): User
    {
        $user = new User(['email' => $role . '@example.test', 'mode' => 'light']);
        $user->id = '00000000-0000-4000-8000-000000000000';
        $user->setRelation('roles', collect([
            (new Role())->forceFill(['name' => $role, 'guard_name' => 'web']),
        ]));
        $user->setRelation('permissions', collect());
        $user->setRelation('personne', null);

        return $user;
    }

    /** Applique uniquement les middlewares « role » de la route. */
    private function estAutorise(RoutingRoute $route, string $role): bool
    {
        Auth::setUser($this->utilisateur($role));

        foreach ($route->gatherMiddleware() as $middleware) {
            if (is_string($middleware) && str_starts_with($middleware, 'role:')) {
                try {
                    (new RoleMiddleware())->handle(new Request(), fn () => response(''), substr($middleware, 5));
                } catch (UnauthorizedException) {
                    return false;
                }
            }
        }

        return true;
    }

    /** @return array<string, RoutingRoute> */
    private function routesAdmin(): array
    {
        return array_filter(
            Route::getRoutes()->getRoutesByName(),
            fn ($nom) => str_starts_with($nom, 'admin.'),
            ARRAY_FILTER_USE_KEY
        );
    }

    public function test_candidat_et_enseignant_n_accedent_qu_aux_routes_ouvertes(): void
    {
        foreach (['user', 'enseignant'] as $role) {
            $autorisees = array_keys(array_filter(
                $this->routesAdmin(),
                fn ($route) => $this->estAutorise($route, $role)
            ));

            $this->assertEqualsCanonicalizing([...self::OUVERTES_A_TOUS, ...self::PROPRES_AU_ROLE[$role]], $autorisees, $role);
        }
    }

    public function test_le_personnel_accede_a_tout_sauf_comptes_et_roles(): void
    {
        foreach (self::PERSONNEL as $role) {
            foreach ($this->routesAdmin() as $nom => $route) {
                // Espaces personnels, contrôlés par le premier test
                if (Str::startsWith($nom, ['admin.mes-temoignages.', 'admin.enseignant.notes.'])) {
                    continue;
                }

                // Actions réservées au seul super-admin
                if (in_array($nom, ['admin.user.toggle-actif', 'admin.user.reset-password'], true)) {
                    $this->assertSame($role === 'super-admin', $this->estAutorise($route, $role), "$role / $nom");
                    continue;
                }

                $attendu = in_array($role, ['super-admin', 'admin'], true)
                    || ! Str::startsWith($nom, self::RESERVEES_ADMIN);

                $this->assertSame($attendu, $this->estAutorise($route, $role), "$role / $nom");
            }
        }
    }

    public function test_un_candidat_ne_peut_pas_se_donner_un_role(): void
    {
        $user = $this->utilisateur('user');

        // La modification (PUT) charge l'utilisateur en base avant le contrôle du rôle :
        // elle est couverte par le premier test, qui n'a pas besoin de la base.
        $this->actingAs($user)->delete('/admin/users/' . $user->id)->assertForbidden();
        $this->actingAs($user)->get('/admin/inscriptions')->assertForbidden();
    }
}
