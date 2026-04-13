docker-compose up -d admin_laravel   # Ya no se reiniciará, pero fallará al arrancar
docker-compose exec admin_laravel bash  # Si el contenedor está corriendo (aunque haya fallado el CMD, el entrypoint puede mantenerlo vivo)
exit
