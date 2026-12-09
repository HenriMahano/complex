<!-- footer -->
<div class="container-fluid">
   <div class="footer">
      <p>© Copyright-<?= date('Y') ?> <a href="mailto:reagwasiv@gmail.com">INSTIGO-Tous les droits sont réservés</a>

      </p>
   </div>
</div>
</div>
</div>
</div>
<!-- jQuery -->
<script src="js/jquery.min.js"></script>
<script src="js/datatables.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<!-- Bootstrap -->
<script src="js/popper.min.js"></script>
<!-- Plugins UI -->
<script src="js/animate.js"></script>
<script src="js/bootstrap-select.js"></script>
<script src="js/owl.carousel.js"></script>
<script src="js/jquery.fancybox.min.js"></script>
<script src="js/perfect-scrollbar.min.js"></script>
<!-- Chart.js (UNE SEULE VERSION) -->
<script src="js/chart.umd.js"></script>
<!-- Adapter Chart -->
<script src="js/chartjs-adapter-date-fns.bundle.min.js"></script>

<!-- (optionnel) -->
<script src="js/utils.js"></script>

<!-- custom -->
<script src="js/custom.js"></script>
<script>

if ('serviceWorker' in navigator) {

    window.addEventListener('load', function(){

        navigator.serviceWorker.register('/complex/service-worker.js')
        .then(function(){

            console.log("COMPLEX PWA activée");

        })
        .catch(function(error){

            console.log(error);

        });

    });

}

</script>
</body>

</html>