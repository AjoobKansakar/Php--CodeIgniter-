<html>
<head>
<title> Data form </title>
<!-- css file connection -->
<link rel="stylesheet" href="<?php echo base_url('assets/css/test.css'); ?>">
</head>
<body>

<?php echo validation_errors(); ?>

<?php echo form_open('form'); ?>

<!-- form -->
<h2 id="title"> Data Entry Form </h2>

<div class="data-form">

    <form class="user-data">
        <label for="date" class="labels"> Date: </label>
        <input type="date" name="date">

        <label for="todo" class="labels"> To do: </label>
        <textarea name="todo" id="todo" rows="4" cols="50" placeholder="Write your tasks here..."></textarea>

        <label for="remarks" class="labels"> Remarks: </label>
        <textarea name="remarks" id="remarks" rows="4" cols="50" placeholder="Write your remarks here..."></textarea>

        <input type="submit" value="Add data" id="add-btn"> 
    </form>

</div>

<?php echo form_close(); ?>

</body>
</html>