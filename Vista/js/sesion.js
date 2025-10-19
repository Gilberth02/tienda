// Mostrar SweetAlert si hay error en la URL
const urlParams = new URLSearchParams(window.location.search);
const errorType = urlParams.get('error');

if (errorType) {
  let title, text;
  
  switch(errorType) {
    case 'credenciales':
      title = 'Error de autenticación';
      text = 'Email o contraseña incorrectos';
      break;
    case 'datos':
      title = 'Datos inválidos';
      text = 'Por favor, ingresa un email válido y contraseña';
      break;
    default:
      title = 'Error';
      text = 'Ocurrió un error al iniciar sesión';
  }
  
  Swal.fire({
    icon: 'error',
    title: title,
    text: text,
    confirmButtonText: 'Intentar nuevamente',
    confirmButtonColor: '#3085d6'
  });
}

// Mostrar mensaje de registro exitoso
const registroExitoso = urlParams.get('registro');
if (registroExitoso === 'exitoso') {
  Swal.fire({
    icon: 'success',
    title: '¡Registro exitoso!',
    text: 'Ahora puedes iniciar sesión con tus credenciales',
    confirmButtonText: 'Continuar',
    confirmButtonColor: '#3085d6'
  });
}