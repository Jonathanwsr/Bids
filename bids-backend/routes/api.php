<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CameraController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\VideoPrintController;
use App\Http\Controllers\FavoritoController;
use App\Http\Controllers\StreamController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\OrganizacaoController;
use App\Http\Controllers\CameraProxyController;
use App\Http\Controllers\CellStreamController;
use App\Http\Controllers\User\UserUserController;





Route::post('/login', [AuthenticatedSessionController::class, 'store']);
Route::post('/register', [RegisteredUserController::class, 'store']);


Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy']);
    
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    
    Route::put('/profile', [UserProfileController::class, 'update']);

    
    Route::apiResource('cameras', CameraController::class);
    Route::get('/cameras/{camera}/videos', [VideoController::class, 'videosPorCamera']);

   
    Route::apiResource('videos', VideoController::class);
    Route::post('videos', [CameraProxyController::class, 'upload']);
    Route::get('videos', [CameraProxyController::class, 'index']);
    Route::apiResource('video-prints', VideoPrintController::class);

  
    Route::post('prints', [VideoPrintController::class, 'store']);

    
    Route::get('favoritos', [FavoritoController::class, 'index']);
    Route::post('favoritos', [FavoritoController::class, 'store']);
    Route::delete('favoritos/{videoId}', [FavoritoController::class, 'destroy']);


    Route::post('/cell-stream/upload', [CellStreamController::class, 'store']);
    Route::get('/cell-stream/list', [CellStreamController::class, 'index']);
    Route::get('/cell-stream/{id}', [CellStreamController::class, 'show']);

    
    Route::post('/streams/start', [StreamController::class, 'start']);
    Route::post('/streams/{id}/stop', [StreamController::class, 'stop']);
    Route::get('/streams', [StreamController::class, 'list']);

    
    Route::get('/streams/pendentes', [StreamController::class, 'pendentes']);
    Route::post('/streams/{id}/aprovar', [StreamController::class, 'aprovar']);
    Route::post('/streams/{id}/destacar', [StreamController::class, 'destacar']);
    Route::delete('/streams/{id}', [StreamController::class, 'remover']);
    Route::get('/organizacoes/{id}', [OrganizacaoController::class, 'show']);
    Route::get('/organizacao/midia', [OrganizacaoController::class, 'listarMidias']);
Route::post('/organizacao/midia', [OrganizacaoController::class, 'adicionarMidia']);  


    
    Route::apiResource('organizacoes', OrganizacaoController::class);
     Route::get('/organizacoes', [OrganizacaoController::class, 'index']);
    Route::post('/organizacoes', [OrganizacaoController::class, 'store']);
    Route::get('/organizacoes/{id}', [OrganizacaoController::class, 'show']);
    Route::put('/organizacoes/{id}', [OrganizacaoController::class, 'update']);
    Route::delete('/organizacoes/{id}', [OrganizacaoController::class, 'destroy']);

    Route::get('/organizacoes/search', [OrganizacaoController::class, 'search']);
    Route::get('/organizacoes/midias/listar', [OrganizacaoController::class, 'listarMidias']);
    Route::post('/organizacoes/midias/adicionar', [OrganizacaoController::class, 'adicionarMidia']);

    Route::post('/organizacoes/{orgId}/add-collaborator', [OrganizacaoController::class, 'addCollaborator']);
    Route::get('/organizacoes/{orgId}/colaboradores', [OrganizacaoController::class, 'listarColaboradores']);

    Route::get('/organizacoes/membros', [OrganizacaoController::class, 'listarMembros']);
    Route::post('/organizacoes/{orgId}/membros', [OrganizacaoController::class, 'adicionarMembro']);
    Route::delete('/organizacoes/{orgId}/membros/{userId}', [OrganizacaoController::class, 'removerMembro']);
});


Route::get('/camera/stream/{ip}', [CameraProxyController::class, 'stream']);