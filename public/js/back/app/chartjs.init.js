$(function() {

    new Chart(document.getElementById("survey-selected"),
    {
        "type":"horizontalBar",
        "data":{"labels":["Teman","Saudara","Orang Tua","Guru","Media Sosial","Radio","Spanduk", "TV", "Brosur", "Sekolah"],
        "datasets":[{
                        "label":"",
                        "data": window.dataSurveyChart,
                        "fill":false,
                        "backgroundColor":[
                            "rgba(75, 192, 192, 0.2)",
                            "rgba(75, 192, 192, 0.2)",
                            "rgba(75, 192, 192, 0.2)",
                            "rgba(75, 192, 192, 0.2)",
                            "rgba(75, 192, 192, 0.2)",
                            "rgba(75, 192, 192, 0.2)",
                            "rgba(75, 192, 192, 0.2)",
                            "rgba(75, 192, 192, 0.2)",
                            "rgba(75, 192, 192, 0.2)",
                            "rgba(75, 192, 192, 0.2)"
                        ],
                        "borderColor":[
                            "rgb(75, 192, 192)",
                            "rgb(75, 192, 192)",
                            "rgb(75, 192, 192)",
                            "rgb(75, 192, 192)",
                            "rgb(75, 192, 192)",
                            "rgb(75, 192, 192)",
                            "rgb(75, 192, 192)",
                            "rgb(75, 192, 192)",
                            "rgb(75, 192, 192)",
                            "rgb(75, 192, 192)"
                        ],
                        "borderWidth":1}
                    ]},
        "options":{
            "scales":{"yAxes":[{"ticks":{"beginAtZero":true}}]}
        }
    });
    
});