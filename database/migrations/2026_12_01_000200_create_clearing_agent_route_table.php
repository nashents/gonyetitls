<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Clearing agents used on a route (Trips > Route Planning). Picking the route
 * on a trip pre-fills the trip's Clearing Agent(s) from this list.
 */
class CreateClearingAgentRouteTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('clearing_agent_route')) {
            return;
        }

        Schema::create('clearing_agent_route', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('route_id')->unsigned();
            $table->foreign('route_id')->references('id')->on('routes')->onDelete('cascade');
            $table->bigInteger('clearing_agent_id')->unsigned();
            $table->foreign('clearing_agent_id')->references('id')->on('clearing_agents')->onDelete('cascade');
            $table->timestamps();
            $table->unique(['route_id', 'clearing_agent_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('clearing_agent_route');
    }
}
