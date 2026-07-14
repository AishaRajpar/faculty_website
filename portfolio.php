<?php include("db.php"); ?>
<?php include("header.php"); ?>

<?php

$id = $_GET['id'];


//    TEACHER + PORTFOLIO

$query = "
SELECT *
FROM teachers
LEFT JOIN portfolio 
ON teachers.teacher_id = portfolio.teacher_id
WHERE teachers.teacher_id = $id
";

$result = mysqli_query($conn, $query);
$teacher = mysqli_fetch_assoc($result);



//    SKILLS

$skills_query = "SELECT * FROM skills WHERE teacher_id = $id";
$skills_result = mysqli_query($conn, $skills_query);



//    EDUCATION

$education_query = "SELECT * FROM education WHERE teacher_id = $id";
$education_result = mysqli_query($conn, $education_query);



//    PROJECTS

$projects_query = "SELECT * FROM projects WHERE teacher_id = $id";
$projects_result = mysqli_query($conn, $projects_query);


//    AWARDS

$awards_query = "SELECT * FROM awards WHERE teacher_id = $id";
$awards_result = mysqli_query($conn, $awards_query);



//    CONTACTS

$contacts_query = "SELECT * FROM contacts WHERE teacher_id = $id";
$contacts_result = mysqli_query($conn, $contacts_query);



//    PUBLICATIONS

$publications_query = "SELECT * FROM publications WHERE teacher_id = $id";
$publications_result = mysqli_query($conn, $publications_query);

?>

<style>

.portfolio-section{
    padding: 60px 0;
    background: #f5f7fb;
   
}

.profile-card{
    background: #fff;
    border-radius: 16px;
    padding: 30px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
}



    .profile-img{
    width: 100%;
    height: 350px;
    object-fit: cover;
    border-radius: 16px;
}

.section-title{
 

    margin-top: 20px;
margin-bottom: 10px;
    color:#0F6E56;
    font-weight: 700;
   
}


    .skill-badge{
        background:#0F6E56;
    color: white;
    padding: 5px 12px;
      border-radius: 30px;
    display: inline-block;
    margin: 3px;
    font-size: 14px;
}

.info-text{
    margin-bottom: 10px;
    font-size: 17px;
}

</style>

<section class="portfolio-section">

<div class="container">

    <div class="profile-card">

        <div class="row align-items-center">

            <!-- LEFT SIDE -->
            <div class="col-md-8">

                <h1>
                    <?= $teacher['teacher_name']; ?>
                </h1>

                <h4 class="text-primary mb-3">
                    <?= $teacher['designation']; ?>
                </h4>

                <p class="info-text">
                    <strong>Email:</strong>
                    <?= $teacher['email']; ?>
                </p>

                <p class="info-text">
                    <strong>Gender:</strong>
                    <?= $teacher['gender']; ?>
                </p>

                <p class="info-text">
                    <strong>LinkedIn:</strong>

                    <a href="<?= $teacher['linkedin_url']; ?>" target="_blank">
                        View Profile
                    </a>
                </p>

                <h3 class="section-title">About</h3>

                <p>
                    <?= $teacher['portfolio_description']; ?>
                </p>

            </div>


            <!-- RIGHT SIDE -->
            <div class="col-md-4">

                <img src="assets/uploads/<?= $teacher['url']; ?>" 
                     class="profile-img">

            </div>

        </div>



        <!-- SKILLS -->
        <h3 class="section-title">Skills</h3>

        <?php while($skill = mysqli_fetch_assoc($skills_result)): ?>

            <span class="skill-badge">
                <?= $skill['skill_name']; ?>
            </span>

        <?php endwhile; ?>



        <!-- EDUCATION -->
        <h3 class="section-title">Education</h3>

        <?php while($education = mysqli_fetch_assoc($education_result)): ?>

            <div class="mb-3">

                <h5>
                    <?= $education['degree_name']; ?>
                </h5>

                <p>
                    <?= $education['institute_name']; ?>
                    -
                    <?= $education['passing_year']; ?>
                </p>

            </div>

        <?php endwhile; ?>



        <!-- PROJECTS -->
        <h3 class="section-title">Projects</h3>

        <?php while($project = mysqli_fetch_assoc($projects_result)): ?>

            <div class="mb-4">

                <h5>
                    <?= $project['project_title']; ?>
                </h5>

                <p>
                    <?= $project['project_description']; ?>
                </p>

                <small>
                    <?= $project['project_year']; ?>
                </small>

            </div>

        <?php endwhile; ?>



        <!-- AWARDS -->
        <h3 class="section-title">Awards</h3>

        <?php while($award = mysqli_fetch_assoc($awards_result)): ?>

            <div class="mb-3">

                <h5>
                    <?= $award['award_name']; ?>
                </h5>

                <small>
                    <?= $award['award_date']; ?>
                </small>

            </div>

        <?php endwhile; ?>



        <!-- PUBLICATIONS -->
        <h3 class="section-title">Publications</h3>

        <?php while($publication = mysqli_fetch_assoc($publications_result)): ?>

            <div class="mb-4">

                <h5>
                    <?= $publication['title']; ?>
                </h5>

                <p>
                    <?= $publication['journal_name']; ?>
                    -
                    <?= $publication['pub_year']; ?>
                </p>

                <a href="<?= $publication['doi_url']; ?>" target="_blank">
                    View Publication
                </a>

            </div>

        <?php endwhile; ?>



        <!-- CONTACT -->
        <h3 class="section-title">Contact</h3>

        <?php while($contact = mysqli_fetch_assoc($contacts_result)): ?>

            <p>
                <?= $contact['phone']; ?>
            </p>

        <?php endwhile; ?>

    </div>

</div>

</section>

<?php include("footer.php"); ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>