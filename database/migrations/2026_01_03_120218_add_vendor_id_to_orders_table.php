public function up()
{
    Schema::table('orders', function (Blueprint $table) {
        $table->unsignedBigInteger('vendor_id')->after('user_id');
    });
}

public function down()
{
    Schema::table('orders', function (Blueprint $table) {
        $table->dropColumn('vendor_id');
    });
}
