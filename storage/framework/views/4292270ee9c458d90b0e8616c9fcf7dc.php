<?php $__env->startSection('content'); ?>

<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Dashboard</h1>
            </div>
        </div>
    </div><!-- /.container-fluid -->
</section>

<div class="card">
    <div class="card-header">
    <h3 class="card-title"><b>Daftar Daerah Project</b></h3>
    </div>
    <!-- /.card-header -->
    <div class="row">
        <div class="col-lg-12 order-2 order-lg-1" data-aos="fade-right" data-aos-delay="50">
            <div id ="map" style = "height:600px;"></div>
        </div>
    </div>
</div>
<!-- /.card -->
<?php 
    $namapersonil = array();
    $statuspersonil = array();
?>



<script type="text/javascript">
    $(function () {
       
      $.ajaxSetup({
          headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
              'Access-Control-Allow-Origin':'*'
          }
      });
  
      var mapOptions;
      var map;
      var layer;
      var marker = new L.Marker([]);
  
      mapOptions = {
        center: [-2.2453693, 115.7125357],
        zoom: 5.2,
        closePopupOnClick: false
      }
  
      var vlocations = [
        <?php $__currentLoopData = $daerahproject; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vdata): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          [ "<?php echo e($vdata->latitude); ?>", "<?php echo e($vdata->longitude); ?>", "<?php echo e($vdata->nama_daerah); ?>", "<?php echo e(!isset($namapersonil[$vdata->nama_daerah]) ? 'Kosong' : implode(",", $namapersonil[$vdata->nama_daerah])); ?>", "<?php echo e(!isset($namapersonil[$vdata->nama_daerah]) ? 'Kosong' : implode(",", $statuspersonil[$vdata->nama_daerah])); ?>"], 
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      ];
      
      // Creating a map object
       map = L.map('map', mapOptions);
  
      // L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
      //     attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
      // }).addTo(map);
      
  
      // L.marker([2.597, 99.327]).addTo(map)
      //     // .bindPopup('A pretty CSS popup.<br> Easily customizable.')
      //     .openPopup();
  
      // L.marker([0.5137907, 101.3587747]).addTo(map)
      //     // .bindPopup('A pretty CSS popup.<br> Easily customizable.')
      //     .openPopup();
      
      showmarkermap(vlocations);
  
  
      function showmarkermap(locations){
        // document.getElementById('leafletmap').innerHTML = "<div id='map' style='height: height:700px;'></div>";
        // Creating map options
        
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
          attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);
  
        if(locations.length>0){
          for (var i = 0; i < locations.length; i++) {
          // console.log(locations[i][4]);
            marker = new L.marker([locations[i][0], locations[i][1]]);
            // marker.myID = i;
            let vpersonil = locations[i][3].split(",");
            let vstatus = locations[i][4].split(",");
            let vtablepersonil = "";
  
            // for (let index = 0; index < vpersonil.length; index++) {
            //   if(vpersonil[index]!="Kosong"){
            //       vtablepersonil = vtablepersonil+`<b>`+(index+1)+`. `+vpersonil[index]+` <font color="`+(vstatus[index]=="Stay" ? "red" : "green")+`">( `+vstatus[index]+` )</font></b><br>`;
            //   }else{
            //       vtablepersonil = vtablepersonil+`<b>`+vpersonil[index]+`</b><br>`;
            //   }
            // }
            marker.addTo(map).bindPopup(`
              <h5>`+locations[i][2]+`</h5>
              <font size="1" color="black">`+vtablepersonil+`</font>
              <br><br>
              
            `, {autoClose: true, autoPan: true});
            // .openPopup();
          //   marker.addTo(map);
          }
        }
      }
  
  });
  
  </script>
  
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.content', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/MAMP/htdocs/terra12/resources/views/home/index.blade.php ENDPATH**/ ?>