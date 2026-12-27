<?php

use App\Http\Controllers\CertificadoController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmitenteController;
use App\Http\Controllers\FechamentoController;
use App\Http\Controllers\LoteController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\NotaFiscalController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RecorrenciaController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\ServicoController;
use App\Http\Controllers\TomadorController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', function () {
//     return Inertia::render('Welcome', [
//         'canLogin' => Route::has('login'),
//         'canRegister' => Route::has('register'),
//         'laravelVersion' => Application::VERSION,
//         'phpVersion' => PHP_VERSION,
//     ]);
// });

// Route::get("/apps-ecommerce-orders", [ProfileController::class, 'index'])->name('order-list');
Route::redirect('/', '/dashboard');

// Treinamento: página pública (sem login), para o contador aprender antes de ter acesso.
Route::inertia('/treinamento', 'Treinamento/index')->name('treinamento');
Route::middleware('auth')->group(function () {
    Route::get('/profile-edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile-update', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile-destroy', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware('permission:dashboard.view')
        ->name('dashboard');

    Route::get('lotes', [LoteController::class, 'index'])->middleware('permission:lotes-emissao.view')->name('lotes.index');
    Route::get('lotes/modelo', [LoteController::class, 'modelo'])->middleware('permission:lotes-emissao.view')->name('lotes.modelo');
    Route::get('lotes/emitir', [LoteController::class, 'emitir'])->middleware('permission:nfse-avulsa.view')->name('lotes.emitir');
    Route::post('lotes/emitir', [LoteController::class, 'emitirStore'])->middleware('permission:nfse-avulsa.create')->name('lotes.emitir.store');
    Route::post('lotes/previa', [LoteController::class, 'previa'])->middleware('permission:lotes-emissao.create')->name('lotes.previa');
    Route::get('lotes/{lote}/rejeitadas', [LoteController::class, 'rejeitadas'])->middleware('permission:lotes-emissao.view')->name('lotes.rejeitadas');
    Route::post('lotes', [LoteController::class, 'store'])->middleware('permission:lotes-emissao.create')->name('lotes.store');
    Route::get('lotes/{lote}', [LoteController::class, 'show'])->middleware('permission:lotes-emissao.view')->name('lotes.show');

    Route::get('notas', [NotaFiscalController::class, 'index'])->middleware('permission:notas-fiscais.view')->name('notas.index');
    Route::get('notas/{nota}', [NotaFiscalController::class, 'show'])->middleware('permission:notas-fiscais.view')->name('notas.show');
    Route::get('notas/{nota}/xml/{tipo}', [NotaFiscalController::class, 'xml'])->middleware('permission:notas-fiscais.view')->name('notas.xml');
    Route::get('notas/{nota}/danfse', [NotaFiscalController::class, 'danfse'])->middleware('permission:notas-fiscais.view')->name('notas.danfse');
    Route::post('notas/{nota}/consultar', [NotaFiscalController::class, 'consultar'])->middleware('permission:notas-fiscais.view')->name('notas.consultar');
    Route::post('notas/{nota}/enviar-email', [NotaFiscalController::class, 'enviarEmail'])->middleware('permission:notas-fiscais.enviar')->name('notas.email');
    Route::post('notas/consultar-pendentes', [NotaFiscalController::class, 'consultarPendentes'])->middleware('permission:notas-fiscais.view')->name('notas.consultar-pendentes');
    Route::get('notas/{nota}/substituir', [NotaFiscalController::class, 'substituir'])->middleware('permission:notas-fiscais.substituir')->name('notas.substituir');
    Route::post('notas/{nota}/substituir', [NotaFiscalController::class, 'substituirStore'])->middleware('permission:notas-fiscais.substituir')->name('notas.substituir.store');
    Route::post('notas/{nota}/cancelar', [NotaFiscalController::class, 'cancelar'])->middleware('permission:notas-fiscais.cancelar')->name('notas.cancelar');

    Route::get('tomadores', [TomadorController::class, 'index'])->middleware('permission:tomadores.view')->name('tomadores.index');
    Route::post('tomadores', [TomadorController::class, 'store'])->middleware('permission:tomadores.create')->name('tomadores.store');
    Route::put('tomadores/{tomador}', [TomadorController::class, 'update'])->middleware('permission:tomadores.edit')->name('tomadores.update');
    Route::delete('tomadores/{tomador}', [TomadorController::class, 'destroy'])->middleware('permission:tomadores.delete')->name('tomadores.destroy');
    Route::get('servicos', [ServicoController::class, 'index'])->middleware('permission:servicos.view')->name('servicos.index');
    Route::post('servicos', [ServicoController::class, 'store'])->middleware('permission:servicos.create')->name('servicos.store');
    Route::put('servicos/{servico}', [ServicoController::class, 'update'])->middleware('permission:servicos.edit')->name('servicos.update');
    Route::delete('servicos/{servico}', [ServicoController::class, 'destroy'])->middleware('permission:servicos.delete')->name('servicos.destroy');

    Route::get('recorrencias', [RecorrenciaController::class, 'index'])->middleware('permission:recorrencias.view')->name('recorrencias.index');
    Route::post('recorrencias', [RecorrenciaController::class, 'store'])->middleware('permission:recorrencias.create')->name('recorrencias.store');
    Route::put('recorrencias/{recorrencia}', [RecorrenciaController::class, 'update'])->middleware('permission:recorrencias.edit')->name('recorrencias.update');
    Route::delete('recorrencias/{recorrencia}', [RecorrenciaController::class, 'destroy'])->middleware('permission:recorrencias.delete')->name('recorrencias.destroy');

    Route::get('fechamento', [FechamentoController::class, 'index'])->middleware('permission:fechamento.view')->name('fechamento.index');
    Route::get('fechamento/excel', [FechamentoController::class, 'excel'])->middleware('permission:fechamento.exportar')->name('fechamento.excel');
    Route::get('fechamento/zip', [FechamentoController::class, 'zip'])->middleware('permission:fechamento.exportar')->name('fechamento.zip');
    // System-wide settings: only the Administrador role, whatever the permission matrix says.
    Route::get('configuracoes', [SettingController::class, 'index'])->middleware('role:Administrador')->name('configuracoes.index');
    Route::post('configuracoes', [SettingController::class, 'update'])->middleware('role:Administrador')->name('configuracoes.update');
    // A1 certificates: throttled because the upload checks a password.
    Route::middleware(['role:Administrador', 'throttle:20,1'])->prefix('configuracoes/certificados')->name('certificados.')->group(function () {
        // Declared before the {emitente} routes so "sistema" is never taken for an id.
        Route::post('sistema', [CertificadoController::class, 'storeSistema'])->name('sistema.store');
        Route::post('sistema/testar', [CertificadoController::class, 'testarSistema'])->name('sistema.testar');
        Route::delete('sistema', [CertificadoController::class, 'destroySistema'])->name('sistema.destroy');
        Route::post('{emitente}', [CertificadoController::class, 'store'])->name('store');
        Route::post('{emitente}/testar', [CertificadoController::class, 'testar'])->name('testar');
        Route::delete('{emitente}', [CertificadoController::class, 'destroy'])->name('destroy');
    });


    // módulos (sidebar) + RBAC
    Route::middleware('permission:modulos.view')->get('/modulos', [ModuleController::class, 'index'])->name('modules.index');
    Route::middleware('permission:modulos.create')->post('/modulos', [ModuleController::class, 'store'])->name('modules.store');
    Route::middleware('permission:modulos.edit')->put('/modulos/{module}', [ModuleController::class, 'update'])->name('modules.update');
    Route::middleware('permission:modulos.delete')->delete('/modulos/{module}', [ModuleController::class, 'destroy'])->name('modules.destroy');

    Route::middleware('permission:papeis-permissoes.view')->get('/papeis', [RoleController::class, 'index'])->name('roles.index');
    Route::middleware('permission:papeis-permissoes.create')->post('/papeis', [RoleController::class, 'store'])->name('roles.store');
    Route::middleware('permission:papeis-permissoes.edit')->put('/papeis/{role}', [RoleController::class, 'update'])->name('roles.update');
    Route::middleware('permission:papeis-permissoes.delete')->delete('/papeis/{role}', [RoleController::class, 'destroy'])->name('roles.destroy');

    Route::middleware('permission:usuarios.view')->get('/usuarios', [UserController::class, 'index'])->name('users.index');
    Route::middleware('permission:usuarios.create')->post('/usuarios', [UserController::class, 'store'])->name('users.store');
    Route::middleware('permission:usuarios.edit')->put('/usuarios/{user}', [UserController::class, 'update'])->name('users.update');
    Route::middleware('permission:usuarios.delete')->delete('/usuarios/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    // emitentes: cada ação também passa pela EmitentePolicy (permissão do módulo + escopo por emitente)
    Route::get('/emitentes', [EmitenteController::class, 'index'])->name('emitentes.index');
    Route::get('/emitentes/consultar-cnpj/{cnpj}', [EmitenteController::class, 'consultarCnpj'])->name('emitentes.consultar-cnpj');
    Route::post('/emitentes', [EmitenteController::class, 'store'])->name('emitentes.store');
    Route::put('/emitentes/{emitente}', [EmitenteController::class, 'update'])->name('emitentes.update');
    Route::delete('/emitentes/{emitente}', [EmitenteController::class, 'destroy'])->name('emitentes.destroy');
});

require __DIR__.'/auth.php';
