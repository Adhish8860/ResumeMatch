<!DOCTYPE html>
<html ng-app="resumeApp">

<head>
    <title>Create Resume</title>

    <script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.8.2/angular.min.js"></script>

    <link rel="stylesheet" href="css/resume.css">
</head>

<body ng-controller="resumeCtrl">

<div class="container">

    <!-- Form Section -->

    <div class="form-section">

        <h2>Create Resume</h2>

        <h3>Personal Information</h3>

        <input type="text"
               ng-model="resume.name"
               placeholder="Full Name">

        <input type="text"
               ng-model="resume.location"
               placeholder="Location">

        <input type="email"
               ng-model="resume.email"
               placeholder="Email">

        <input type="text"
               ng-model="resume.phone"
               placeholder="Phone Number">

        <input type="text"
               ng-model="resume.linkedin"
               placeholder="LinkedIn URL">

        <input type="text"
               ng-model="resume.github"
               placeholder="GitHub URL (Optional)">

        <h3>Career Objective</h3>

        <textarea
            ng-model="resume.objective"
            placeholder="Career Objective"></textarea>

        <h3>Skills</h3>

        <textarea
            ng-model="resume.skills"
            placeholder="Skills"></textarea>

        <h3>Education</h3>

        <textarea
            ng-model="resume.education"
            placeholder="Education"></textarea>

        <h3>Projects</h3>

        <textarea
            ng-model="resume.projects"
            placeholder="Projects"></textarea>

        <button ng-click="saveResume()">
            Save Resume
        </button>

    </div>

    <!-- Preview Section -->

    <div class="preview-section">

        <div class="resume-header">

            <h1>{{resume.name}}</h1>

            <div class="linkedin" ng-if="resume.linkedin">
                {{resume.linkedin}}
            </div>

            <div class="contact-info">

                <span ng-if="resume.location">
                    {{resume.location}}
                </span>

                <span ng-if="resume.phone">
                    | {{resume.phone}}
                </span>

                <span ng-if="resume.email">
                    | {{resume.email}}
                </span>

                <span ng-if="resume.github">
                    | {{resume.github}}
                </span>

            </div>

        </div>

        <hr>

        <h2>CAREER OBJECTIVE</h2>
        <p>{{resume.objective}}</p>

        <hr>

        <h2>EDUCATION</h2>
        <pre class="resume-text">{{resume.education}}</pre>

        <hr>

        <h2>PROJECTS</h2>
        <pre class="resume-text">{{resume.projects}}</pre>

        <hr>

        <h2>SKILLS</h2>
        <pre class="resume-text">{{resume.skills}}</pre>

    </div>

</div>

<script>

var app = angular.module("resumeApp", []);

app.controller("resumeCtrl", function($scope, $http){

    $scope.resume = {};

    $scope.saveResume = function(){

        if(!$scope.resume.name)
        {
            alert("Please enter Full Name");
            return;
        }

        $http.post(
            "api/saveResume.php",
            $scope.resume
        )
        .then(function(response){

            if(response.data.trim() == "success")
            {
                alert("Resume Saved Successfully");

                // Optional reset form
                // $scope.resume = {};
            }
            else
            {
                alert("Database Error");
            }

        })
        .catch(function(){

            alert("Server Error");

        });

    };

});

</script>

</body>
</html>