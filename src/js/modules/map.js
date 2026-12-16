function initMap() {

    let mapElement = document.getElementById('map');
    let centerCoords = mapElement.getAttribute('data-center').split(',').map(Number);
    let placemarkCoords = mapElement.getAttribute('data-placemark').split(',').map(Number);

    function init() {
        var myMap = new ymaps.Map("map", {
            center: centerCoords,
            zoom: 17,
        }, {
            suppressMapOpenBlock: true
        });

        myMap.controls.add('zoomControl')

        var myPlacemark = new ymaps.Placemark(placemarkCoords, {}, {
            preset: 'twirl#redIcon'
        });



        myMap.geoObjects.add(myPlacemark);
        myMap.controls.remove('routeEditor');
    }

    if (window.ymaps) {
        window.ymaps.ready(init);
        return;
    }

    const script = document.createElement('script');
    script.src = 'https://api-maps.yandex.ru/2.0/?load=package.standard,package.geoObjects&lang=ru-RU';
    script.async = true;
    script.onload = () => window.ymaps?.ready(init);
    script.onerror = () => console.warn('Не удалось загрузить Яндекс Карты');
    document.head.appendChild(script);
}

export default initMap;
