<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = new User;  $admin->name = 'administrador';     $admin->nickName = 'admin';             $admin->password = bcrypt('mantenimiento'); $admin->legajo = '1';       $admin->enable = true;  $admin->email =  'admin@fscnet.com.ar'; $admin->save();

        $users = new User;	$users->name = 'Carlos Maggiotti';	$users->nickName = 'CARLOSMAG';	        $users->password = bcrypt('clave');			$users->legajo = '649';		$users->email =  'C.Maggiotti@FSCNet.com.ar';	    $users->enable = true;	$users->save();
        $users = new User;	$users->name = 'M.Obregon';			$users->nickName = 'M.Obregon';	        $users->password = bcrypt('clave');			$users->legajo = '6567';	$users->email =  'M.Obregon@FSCNet.com.ar';	        $users->enable = false;	$users->save();
        $users = new User;	$users->name = 'M.Arguello';		$users->nickName = 'M.Arguello';	    $users->password = bcrypt('clave');		    $users->legajo = '6592';	$users->email =  'M.Arguello@FSCNet.com.ar';	    $users->enable = false;	$users->save();
        $users = new User;	$users->name = 'J.Carlon';			$users->nickName = 'J.Carlon';	        $users->password = bcrypt('clave');			$users->legajo = '6596';	$users->email =  'J.Carlon@fscnet.com.ar';	        $users->enable = false;	$users->save();
        $users = new User;	$users->name = 'G.Gomez';			$users->nickName = 'G.Gomez';	        $users->password = bcrypt('clave');			$users->legajo = '450';		$users->email =  'G.Gomez@FSCNet.com.ar';	        $users->enable = false;	$users->save();
        $users = new User;	$users->name = 'O.Pereyra';			$users->nickName = 'O.Pereyra';	        $users->password = bcrypt('clave');			$users->legajo = '6523';	$users->email =  'O.Pereyra@FSCNet.com.ar';	        $users->enable = true;	$users->save();
        $users = new User;	$users->name = 'O.Padron';			$users->nickName = 'O.Padron';	        $users->password = bcrypt('clave');			$users->legajo = '6587';	$users->email =  'O.Padron@FSCNet.com.ar';	        $users->enable = true;	$users->save();
        $users = new User;	$users->name = 'I.Benites';			$users->nickName = 'I.Benites';	        $users->password = bcrypt('clave');			$users->legajo = '6432';	$users->email =  'I.Benites@FSCNet.com.ar';	        $users->enable = false;	$users->save();
        $users = new User;	$users->name = 'M.Gatti';			$users->nickName = 'M.Gatti';	        $users->password = bcrypt('clave');			$users->legajo = '6430';	$users->email =  'M.Gatti@FSCNet.com.ar';	        $users->enable = false;	$users->save();
        $users = new User;	$users->name = 'P.Hermosi';			$users->nickName = 'P.Hermosi';	        $users->password = bcrypt('clave');			$users->legajo = '602';		$users->email =  'P.Hermosi@fscnet.com.ar';	        $users->enable = false;	$users->save();
        $users = new User;	$users->name = 'D.Cepeda';			$users->nickName = 'D.Cepeda';	        $users->password = bcrypt('clave');			$users->legajo = '6543';	$users->email =  'D.Cepeda@FSCNet.com.ar';	        $users->enable = false;	$users->save();
        $users = new User;	$users->name = 'M.Nunez';			$users->nickName = 'M.Nuñez';	        $users->password = bcrypt('clave');			$users->legajo = '333';		$users->email =  'M.Nunez@fscnet.com.ar';	        $users->enable = true;	$users->save();
        $users = new User;	$users->name = 'L.Falabella';		$users->nickName = 'L.Falabella';	    $users->password = bcrypt('clave');			$users->legajo = '707';		$users->email =  'L.Falabella@fscnet.com.ar';	    $users->enable = true;	$users->save();
        $users = new User;	$users->name = 'J.Meza';			$users->nickName = 'J.Meza';	        $users->password = bcrypt('clave');			$users->legajo = '2090';	$users->email =  'J.Meza@FSCNet.com.ar';	        $users->enable = true;	$users->save();
        $users = new User;	$users->name = 'A.Paredes';			$users->nickName = 'A.Paredes';	        $users->password = bcrypt('clave');			$users->legajo = '543';		$users->email =  'A.Paredes@FSCNet.com.ar';	        $users->enable = true;	$users->save();
        $users = new User;	$users->name = 'S.Cordoba';			$users->nickName = 'S.Cordoba';	        $users->password = bcrypt('clave');			$users->legajo = '1509';	$users->email =  'S.Cordoba@FSCNet.com.ar';	        $users->enable = true;	$users->save();
        $users = new User;	$users->name = 'M.More';			$users->nickName = 'M.More';	        $users->password = bcrypt('clave');			$users->legajo = '1188';	$users->email =  'M.More@FSCNet.com.ar';	        $users->enable = true;	$users->save();
        $users = new User;	$users->name = 'R.Toledo';			$users->nickName = 'R.Toledo';	        $users->password = bcrypt('clave');			$users->legajo = '6257';	$users->email =  'R.Toledo@FSCNet.com.ar';	        $users->enable = false;	$users->save();
        $users = new User;	$users->name = 'F.Acosta';			$users->nickName = 'F.Acosta';	        $users->password = bcrypt('clave');			$users->legajo = '6310';	$users->email =  'RF.Acosta@FSCNet.com.ar';	        $users->enable = true;	$users->save();
        $users = new User;	$users->name = 'C.Levato';			$users->nickName = 'C.Levato';	        $users->password = bcrypt('clave');			$users->legajo = '718';		$users->email =  'C.Levato@fscnet.com.ar';	        $users->enable = false;	$users->save();
        $users = new User;	$users->name = 'M.DiMarco';			$users->nickName = 'M.DiMarco';	        $users->password = bcrypt('clave');			$users->legajo = '6336';	$users->email =  'M.DiMarco@FSCNet.com.ar';	        $users->enable = false;	$users->save();
        $users = new User;	$users->name = 'A.Sforzini';	    $users->nickName = 'A.Sforzini';	    $users->password = bcrypt('clave');	        $users->legajo = '506';		$users->email =  'Adriana.Sforzini@fscnet.com.ar';	$users->enable = true;	$users->save();
        $users = new User;	$users->name = 'N.Kovalchuk';		$users->nickName = 'N.Kovalchuk';	    $users->password = bcrypt('clave');		    $users->legajo = '425';		$users->email =  'N.Kovalchuk@FSCNet.com.ar';	    $users->enable = false;	$users->save();
        $users = new User;	$users->name = 'R.Montaño';			$users->nickName = 'r.montaño';	        $users->password = bcrypt('clave');			$users->legajo = '6342';	$users->email =  'R.Montano@FSCNet.com.ar';	        $users->enable = true;	$users->save();
        $users = new User;	$users->name = 'M.Gimenez';			$users->nickName = 'M.Gimenez';	        $users->password = bcrypt('clave');			$users->legajo = '6638';	$users->email =  'M.Gimenez@fscnet.com.ar';	        $users->enable = true;	$users->save();
        $users = new User;	$users->name = 'H.Laurido';			$users->nickName = 'H.Laurido';	        $users->password = bcrypt('clave');			$users->legajo = '6388';	$users->email =  'H.Laurido@fscnet.com.ar';	        $users->enable = false;	$users->save();
        $users = new User;	$users->name = 'M.Lopez';			$users->nickName = 'M.Lopez';	        $users->password = bcrypt('clave');			$users->legajo = '1667';	$users->email =  'M.Lopez@FSCNet.com.ar';	        $users->enable = true;	$users->save();
        $users = new User;	$users->name = 'A.Garcia';			$users->nickName = 'A.Garcia';	        $users->password = bcrypt('clave');			$users->legajo = '6444';	$users->email =  'A.Garcia@fscnet.com.ar';	        $users->enable = false;	$users->save();
        $users = new User;	$users->name = 'V.Magallanes';		$users->nickName = 'V.Magallanes';	    $users->password = bcrypt('clave');		    $users->legajo = '6520';	$users->email =  'V.Magallanes@fscnet.com.ar';	    $users->enable = true;	$users->save();
        $users = new User;	$users->name = 'D.Fernandez';		$users->nickName = 'D.Fernandez';	    $users->password = bcrypt('clave');		    $users->legajo = '6443';	$users->email =  'D.Fernandez@fscnet.com.ar';	    $users->enable = true;	$users->save();
        $users = new User;	$users->name = 'S.Sanchez';			$users->nickName = 'S.Sanchez';	        $users->password = bcrypt('clave');			$users->legajo = '445';		$users->email =  'S.Sanchez@fscnet.com.ar';	        $users->enable = false;	$users->save();
        $users = new User;	$users->name = 'O.Aguiar';			$users->nickName = 'O.Aguiar';	        $users->password = bcrypt('clave');			$users->legajo = '6465';	$users->email =  'O.Aguiar@FSCNet.com.ar';	        $users->enable = true;	$users->save();
        $users = new User;	$users->name = 'H.Fernandez';		$users->nickName = 'H.Fernandez';	    $users->password = bcrypt('clave');		    $users->legajo = '302';		$users->email =  'H.Fernandez@FSCNet.com.ar';	    $users->enable = true;	$users->save();
        $users = new User;	$users->name = 'F.Schubert';		$users->nickName = 'F.Schubert';	    $users->password = bcrypt('clave');		    $users->legajo = '6470';	$users->email =  'F.Schubert@FSCNet.com.ar';	    $users->enable = true;	$users->save();
        $users = new User;	$users->name = 'W.Bogner';			$users->nickName = 'W.Bogner';	        $users->password = bcrypt('clave');			$users->legajo = '6121';	$users->email =  'W.Bogner@FSCNet.com.ar';	        $users->enable = true;	$users->save();
        $users = new User;	$users->name = 'C.Altamiranda';		$users->nickName = 'C.Altamiranda';	    $users->password = bcrypt('clave');		    $users->legajo = '704';		$users->email =  'C.Altamiranda@FSCNet.com.ar';	    $users->enable = true;	$users->save();
        $users = new User;	$users->name = 'E.Brest';			$users->nickName = 'E.Brest';	        $users->password = bcrypt('clave');			$users->legajo = '6516';	$users->email =  'E.Brest@fscnet.com.ar';	        $users->enable = true;	$users->save();
        $users = new User;	$users->name = 'J.Zbinden';			$users->nickName = 'J.Zbinden';	        $users->password = bcrypt('clave');			$users->legajo = '6517';	$users->email =  'J.Zbinden@FSCNet.com.ar';	        $users->enable = true;	$users->save();
        $users = new User;	$users->name = 'C.Prado';			$users->nickName = 'C.Prado';	        $users->password = bcrypt('clave');			$users->legajo = '1662';	$users->email =  'C.Prado@FSCNet.com.ar';	        $users->enable = true;	$users->save();
        $users = new User;	$users->name = 'A.Barrientos';		$users->nickName = 'A.Barrientos';	    $users->password = bcrypt('clave');		    $users->legajo = '509';		$users->email =  'A.Barrientos@FSCNet.com.ar';	    $users->enable = true;	$users->save();
        $users = new User;	$users->name = 'L.Soruco';			$users->nickName = 'L.Soruco';	        $users->password = bcrypt('clave');			$users->legajo = '6558';	$users->email =  'L.Soruco@FSCNet.com.ar';	        $users->enable = true;	$users->save();
        $users = new User;	$users->name = 'M.Nalbandian';		$users->nickName = 'M.Nalbandian';	    $users->password = bcrypt('clave');		    $users->legajo = '469';		$users->email =  'M.Nalbandian@fscnet.com.ar';	    $users->enable = true;	$users->save();
        $users = new User;	$users->name = 'G.Torres';			$users->nickName = 'G.Torres';	        $users->password = bcrypt('clave');			$users->legajo = '6041';	$users->email =  'G.Torres@fscnet.com.ar';	        $users->enable = true;	$users->save();
    }

}
