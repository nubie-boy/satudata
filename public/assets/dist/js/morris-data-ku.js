/*Morris Init*/
$(function() {
    "use strict";

    if ($('#morris_extra_bar_chart').length > 0)
    // Morris bar chart
        Morris.Bar({
        element: 'morris_extra_bar_chart',
        data: [morris],
        xkey: 'y',
        ykeys: morrislabel,
        labels: morrislabel,
        barColors: color_random,
        barOpacity: 1,
        hideHover: 'auto',
        grid: false,
        resize: true,
        gridTextColor: '#878787',
        gridTextFamily: "Roboto"
    });

});