<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\Base\BaseRepository;
use App\Repositories\Base\BaseRepositoryInterface;
use App\Repositories\UserRepository;
use App\Repositories\UserRepositoryInterface;
use App\Repositories\ListadoCatRepository;
use App\Repositories\ListadoCatRepositoryInterface;
use App\Repositories\CotizacionRepository;
use App\Repositories\CotizacionRepositoryInterface;
use App\Repositories\ClienteRepository;
use App\Repositories\ClienteRepositoryInterface;
use App\Repositories\TransportacionCotRepository;
use App\Repositories\TransportacionCotRepositoryInterface;
use App\Repositories\AlojamientoCotRepository;
use App\Repositories\AlojamientoCotRepositoryInterface;
use App\Repositories\PlanAlimentosCotRepository;
use App\Repositories\PlanAlimentosCotRepositoryInterface;
use App\Repositories\TransfersCotRepository;
use App\Repositories\TransfersCotRepositoryInterface;
use App\Repositories\ServiciosAdicionalesCotRepository;
use App\Repositories\ServiciosAdicionalesCotRepositoryInterface;
use App\Repositories\EventosCotRepository;
use App\Repositories\EventosCotRepositoryInterface;
use App\Repositories\GastosAdicionalesCotRepository;
use App\Repositories\GastosAdicionalesCotRepositoryInterface;
use App\Repositories\RutasCotRepository;
use App\Repositories\RutasCotRepositoryInterface;
use App\Repositories\CursosCotRepository;
use App\Repositories\CursosCotRepositoryInterface;
use App\Repositories\CrucerosCotRepository;
use App\Repositories\CrucerosCotRepositoryInterface;
use App\Repositories\AutosCotRepository;
use App\Repositories\AutosCotRepositoryInterface;
use App\Repositories\EnvioEmailRepository;
use App\Repositories\EnvioEmailRepositoryInterface;
use App\Repositories\PagosRepository;
use App\Repositories\PagosRepositoryInterface;
use App\Repositories\AeropuertosRepository;
use App\Repositories\AeropuertosRepositoryInterface;
use App\Repositories\AutosRepository;
use App\Repositories\AutosRepositoryInterface;
use App\Repositories\CiudadesRepository;
use App\Repositories\CiudadesRepositoryInterface;
use App\Repositories\CompaniasRepository;
use App\Repositories\CompaniasRepositoryInterface;
use App\Repositories\CrucerosRepository;
use App\Repositories\CrucerosRepositoryInterface;
use App\Repositories\CursosRepository;
use App\Repositories\CursosRepositoryInterface;
use App\Repositories\EstacionesRepository;
use App\Repositories\EstacionesRepositoryInterface;
use App\Repositories\HotelesRepository;
use App\Repositories\HotelesRepositoryInterface;
use App\Repositories\ProveedoresRepository;
use App\Repositories\ProveedoresRepositoryInterface;
use App\Repositories\RutasRepository;
use App\Repositories\RutasRepositoryInterface;
use App\Repositories\ServiciosAdicionalesRepository;
use App\Repositories\ServiciosAdicionalesRepositoryInterface;
use App\Repositories\TransfersRepository;
use App\Repositories\TransfersRepositoryInterface;
use App\Repositories\TrasladosRepository;
use App\Repositories\TrasladosRepositoryInterface;
use App\Repositories\ExtrasCotRepository;
use App\Repositories\ExtrasCotRepositoryInterface;
use App\Repositories\CatTipoTransportacionRepository;
use App\Repositories\CatTipoTransportacionRepositoryInterface;
use App\Repositories\AnexoCotizacionRepository;
use App\Repositories\AnexoCotizacionRepositoryInterface;
use App\Repositories\TransportacionTuristicaRepository;
use App\Repositories\TransportacionTuristicaRepositoryInterface;
use App\Repositories\FerrysRepository;
use App\Repositories\FerrysRepositoryInterface;
use App\Repositories\DisenaEstiloRepository;
use App\Repositories\DisenaEstiloRepositoryInterface;
use App\Repositories\TaxiCotRepository;
use App\Repositories\TaxiCotRepositoryInterface;
use App\Repositories\PaginasFrecuentesRepository;
use App\Repositories\PaginasFrecuentesRepositoryInterface;

use App\Services\LogService;
use App\Services\LogServiceInterface;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Schema;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(BaseRepositoryInterface::class, BaseRepository::class);
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
        $this->app->bind(ListadoCatRepositoryInterface::class, ListadoCatRepository::class);
        $this->app->bind(CotizacionRepositoryInterface::class, CotizacionRepository::class);
        $this->app->bind(ClienteRepositoryInterface::class, ClienteRepository::class);
        $this->app->bind(TransportacionCotRepositoryInterface::class, TransportacionCotRepository::class);
        $this->app->bind(AlojamientoCotRepositoryInterface::class, AlojamientoCotRepository::class);
        $this->app->bind(PlanAlimentosCotRepositoryInterface::class, PlanAlimentosCotRepository::class);
        $this->app->bind(TransfersCotRepositoryInterface::class, TransfersCotRepository::class);
        $this->app->bind(ServiciosAdicionalesCotRepositoryInterface::class, ServiciosAdicionalesCotRepository::class);
        $this->app->bind(EventosCotRepositoryInterface::class, EventosCotRepository::class);
        $this->app->bind(GastosAdicionalesCotRepositoryInterface::class, GastosAdicionalesCotRepository::class);
        $this->app->bind(RutasCotRepositoryInterface::class, RutasCotRepository::class);
        $this->app->bind(CursosCotRepositoryInterface::class, CursosCotRepository::class);
        $this->app->bind(CrucerosCotRepositoryInterface::class, CrucerosCotRepository::class);
        $this->app->bind(AutosCotRepositoryInterface::class, AutosCotRepository::class);
        $this->app->bind(EnvioEmailRepositoryInterface::class, EnvioEmailRepository::class);
        $this->app->bind(PagosRepositoryInterface::class, PagosRepository::class);
        $this->app->bind(AeropuertosRepositoryInterface::class, AeropuertosRepository::class);
        $this->app->bind(AutosRepositoryInterface::class, AutosRepository::class);
        $this->app->bind(CiudadesRepositoryInterface::class, CiudadesRepository::class);
        $this->app->bind(CompaniasRepositoryInterface::class, CompaniasRepository::class);
        $this->app->bind(CrucerosRepositoryInterface::class, CrucerosRepository::class);
        $this->app->bind(CursosRepositoryInterface::class, CursosRepository::class);
        $this->app->bind(EstacionesRepositoryInterface::class, EstacionesRepository::class);
        $this->app->bind(HotelesRepositoryInterface::class, HotelesRepository::class);
        $this->app->bind(ProveedoresRepositoryInterface::class, ProveedoresRepository::class);
        $this->app->bind(RutasRepositoryInterface::class, RutasRepository::class);
        $this->app->bind(ServiciosAdicionalesRepositoryInterface::class, ServiciosAdicionalesRepository::class);
        $this->app->bind(TransfersRepositoryInterface::class, TransfersRepository::class);
        $this->app->bind(TrasladosRepositoryInterface::class, TrasladosRepository::class);
        $this->app->bind(ExtrasCotRepositoryInterface::class, ExtrasCotRepository::class);
        $this->app->bind(CatTipoTransportacionRepositoryInterface::class, CatTipoTransportacionRepository::class);
        $this->app->bind(AnexoCotizacionRepositoryInterface::class, AnexoCotizacionRepository::class);
        $this->app->bind(TransportacionTuristicaRepositoryInterface::class, TransportacionTuristicaRepository::class);
        $this->app->bind(FerrysRepositoryInterface::class, FerrysRepository::class);
        $this->app->bind(DisenaEstiloRepositoryInterface::class, DisenaEstiloRepository::class);
        $this->app->bind(TaxiCotRepositoryInterface::class, TaxiCotRepository::class);
        $this->app->bind(PaginasFrecuentesRepositoryInterface::class, PaginasFrecuentesRepository::class);

        // $this->app->bind(LogServiceInterface::class, LogService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (env('APP_ENV') !== 'local') {
            $this->app['request']->server->set('HTTPS', true);
            URL::forceScheme('https');
        }

        Schema::defaultStringLength(500);
    }
}
