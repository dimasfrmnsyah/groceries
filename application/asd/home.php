<head>
<link href="//netdna.bootstrapcdn.com/bootstrap/3.2.0/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
<link rel="stylesheet" href="<?php echo base_url();?>assets/css/styleq.css">
<script src="//netdna.bootstrapcdn.com/bootstrap/3.2.0/js/bootstrap.min.js"></script>
<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
<link href="https://fonts.googleapis.com/css?family=Roboto:400,700&display=swap" rel="stylesheet">
<!------ Include the above in your HEAD tag ---------->
</head>
<title>Kegiatan BAPPPPEDA Sumedang </title>

<style type="text/css">
    body{
        font-size: 12px;
        padding:  15px 0px;
        font-family: 'Roboto', sans-serif;
    }
    .heading{
        margin-bottom: 15px;
        height: 100px; 
        background: #008d99; 
        border: 2px solid #026e77;
        position: relative;
        padding: 10px;
        text-align: right;
        padding-right: 100px;
    }   
    .title{
        font-size: 30px;
        font-weight: 700;
        color: #fff;
    }
    .date{
        padding: 10px;
        background: yellow;
        position: absolute;
        top: 10px;
        border: 2px solid #026e77; 
        height: 80px;
        text-transform: uppercase;
        font-size: 20px;
        font-weight: 700;
        right: 10px;
    }
    .rapat-box{
        position: relative;
        margin-bottom: 15px;
        height: 150px;
        padding: 10px;
        border: 2px solid #026e77;
    }
    .rapat-title{
        margin-bottom: 10px;
        font-size: 16px;
        font-weight: 700;
    }
    .rapat-time{
        color: orange;
        margin-bottom: 20px;
        font-weight: 700;
        font-size: 30px;
    }
    .rapat-caption{
        position: absolute;
        bottom: 5px;
        font-size: 14px;
    }
    table{
        border: 2px solid #026e77 !important;
    }
    table tr td, table tr th  {
        color: #fff;
        font-size: 14px;
        text-align: center;
        border-color: #026e77 !important;
        background: #008d99 !important;
        vertical-align: middle !important;
    }
 

    table tr:nth-child(even) td {
        background-color: #00848e !important;
    }
</style>



<body>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="heading">
                <div class="title">
                    <h1>JADWAL KEGIATAN BAPPPPEDA SUMEDANG</h1>
                </div>
                <div class="date">
                    <?= date('d'); ?>
                    <?= date('M'); ?><br>
                    <?= date('Y'); ?>
                </div> 
            </div>
        </div>
        <br>

 <br>
 <br>
 <br>
 <br>
 <br>
 <br>
 <br>
 <br>
 
        <div class="col-md-12">
            <div id="no-more-tables">
                <table class="col-md-12 table table-striped table-bordered table-dark">
                	<thead class="cf">
            			<tr class="danger">
                            <th class="text-center">Nomor</th> 
                            <th class="text-center df">Tanggal</th>
                            <th class="text-center" width="5%">Jam</th>
                            <th class="text-center df">Uraian</th>
                            <th width="10%" fclass="text-center df">Tempat Kegiatan</th>
                            <th class="text-center df">Alamat Kegiatan</th>
                            <th class="text-center">Pelaksana</th>
                            <th class="text-center df">Keterangan</th>
            			</tr>
                                    <?php $i=1; ?>
                                    <?php foreach($result as $res) { ?>
                                    <tr class="warning">
                                        <td><?php echo $i++; ?></td>
                                        <td class="df" width="14%"><?php echo tanggal_lokal($res->tanggal);?></td>
                                        <td class="text-center"><?php echo substr($res->jam_mulai, 0, 5);?> <br> - <br> <?php echo substr($res->jam_selesai, 0, 5);?></td>
                                        <td class="df"><?php echo $res->uraian_kegiatan;?></td>
                                        <td><?php echo $res->tempat_kegiatan;?></td>
                                        <td class="df"><?php echo $res->alamat;?></td>
                                        <td><?php echo $res->pelaksana;?></td>
                                        <td class="df"><?php echo $res->keterangan;?></td> 
                                    </tr>
                                    <?php } ?>
            		</thead>
            		<tbody>
            		</tbody>
            	</table>
            </div>
        </div> 
    </div> 
</div>
        <div class="col-md-3"> 
            <div class="rapat-box">
                    <span class="text-success">Rapat sedang berjalan</span><br>
                <div class="rapat-title">
                    <?= ($sedang_berjalan) ? $sedang_berjalan->nama_rapat : 'tidak ada rapat sedang berjalan' ?></div>
                <div class="rapat-time"><?= ($sedang_berjalan) ? $sedang_berjalan->jam : '' ?></div>
                <div class="rapat-caption"> 
                    <span><b>tempat : </b><?= ($sedang_berjalan) ? $sedang_berjalan->tempat : '' ?></span>
                 </div>
            </div>
        </div>
        <div class="col-md-6"></div>
        <?php

            $selanjutnya = $this->model_kegiatan->selanjutnya(isset($sedang_berjalan->jam) ? $sedang_berjalan->jam : '');
        ?> 
        <div class="col-md-3"> 
            <div class="rapat-box">
                    <span class="text-danger">Rapat selanjutnya</span><br>
                <div class="rapat-title"><?= ($selanjutnya) ? $selanjutnya->nama_rapat : 'tidak ada rapat selanjutnya' ?></div> 
                <div class="rapat-time"><?= ($selanjutnya) ? $selanjutnya->jam : '' ?></div>
                <div class="rapat-caption">
                    <span><b>tempat : </b><?= ($selanjutnya) ? $selanjutnya->tempat : '' ?></span> </div>
            </div>
        </div>
</body> 

<script language="javascript">
        <?php 
        $jam = array();
        foreach ($result as $idx => $res) {
            $year = Date('Y');
            $month = Date('m');
            $day = Date('d');
            $hour = explode(':', $res->jam_mulai)[0];
            $min = explode(':', $res->jam_mulai)[1];
            $jam[$idx] = "new Date('$year', '$month', '$day', '$hour', '$min')";
        }
        ?>
    const jam = <?php echo str_replace('"', "",json_encode($jam)) ?>;
    const today = new Date();
    setTimeout(function(){
        jam.map(time => { 
            if( time > today ){ 
            window.location.reload(1);
            }
        }) 
    }, 60000 * 5);
</script>