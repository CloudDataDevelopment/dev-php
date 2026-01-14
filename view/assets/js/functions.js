     
//fecha reservation
     // Obtener la fecha actual
      var fechaHoy = new Date();
      var año = fechaHoy.getFullYear();
      var mes = ('0' + (fechaHoy.getMonth() + 1)).slice(-2); // Mes (0-11) + 1, se asegura de tener 2 dígitos
      var dia = ('0' + fechaHoy.getDate()).slice(-2); // Día, se asegura de tener 2 dígitos

      // Establecer la fecha mínima (principio del mes actual)
      var fechaMin = año + '-' + mes + '-01';

      // Establecer la fecha máxima (último día del mes actual)
      var ultimoDiaMes = new Date(año, fechaHoy.getMonth() + 1, 0).getDate();
      var fechaMax = año + '-' + mes + '-' + ('0' + ultimoDiaMes).slice(-2);

      // Asignar los valores a los atributos min y max del input
      document.getElementById("f_ini").min = fechaMin;
      document.getElementById("f_ini").max = fechaMax;

        // Asignar los valores a los atributos min y max del input
      document.getElementById("f_fin").min = fechaMin;
      document.getElementById("f_fin").max = fechaMax;

      // Opcional: establecer el valor predeterminado al primer día del mes
      document.getElementById("f_ini").value = fechaMin;


      const fechaIni = document.getElementById('f_ini');
      const fechaFin = document.getElementById('f_fin');
      const errorNombre = document.getElementById('error-nombre');
      //const miBoton = document.getElementById('btn-reservation');

      fechaIni.addEventListener('blur', function() {
        if (fechaIni.value > fechaFin.value) {
          errorNombre.style.display = 'block';
          document.getElementById('btn-reservation').disabled = true;
        } else {
          errorNombre.style.display = 'none';
          document.getElementById('btn-reservation').disabled = false;
        }
      });