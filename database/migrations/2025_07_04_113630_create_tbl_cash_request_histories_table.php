<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTblCashRequestHistoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_cash_request_histories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('proj_ref_id')->index();
            $table->string('action')->nullable();
            $table->text('comments')->nullable();
            $table->string('performed_by')->nullable(); 
            $table->timestamp('performed_at')->useCurrent();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tbl_cash_request_histories');
    }
}
