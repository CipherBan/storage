<?php
/*
 * Template Name: Author Page
 * Template Post Type: page
 */
get_header();
?>

<!-- Author's Page HTML -->
<div id="authorPage">
    <h2 class="page-title">Create New Draft Page</h2>
    <div class="input-group">
        <label for="titleInput">Title:</label>
        <input type="text" id="titleInput" name="titleInput" placeholder="Enter title" autocomplete="off">
        <span id="titleError" style="color: red;"></span>
    </div>

    <div class="action-buttons">
        <button id="writeTextButton" class="upload-button">Write Text</button>
        <button id="uploadFileButton" class="upload-button">Upload File</button>
    </div>

    <div id="uploadOptions">
        <!-- Text Input Field -->
        <div id="textInputField" class="upload-field">
            <label for="textInput">Text Content:</label>
            <textarea id="textInput" name="textInput" rows="4" cols="50"></textarea>
            <div class="encryption-group">
                <label for="loginCodeInputText">Login Code:</label>
                <input type="text" id="loginCodeInputText" class="loginCodeInput" placeholder="Enter login code" autocomplete="off">
                <button class="encrypt-button">Encrypt</button>
                <label for="combinedKeyText">Combined Key:</label>
                <input type="text" id="combinedKeyText" class="combinedKey" readonly>
                <button class="copy-button">Copy</button>
            </div>
        </div>

        <!-- File Upload Field (Document, Image, Video) -->
        <div id="fileInputField" class="upload-field">
            <label for="fileInput">Upload File:</label>
            <input type="file" id="fileInput" name="fileInput">
            <div class="encryption-group">
                <label for="loginCodeInputFile">Login Code:</label>
                <input type="text" id="loginCodeInputFile" class="loginCodeInput" placeholder="Enter login code" autocomplete="off">
                <button class="encrypt-button">Encrypt</button>
                <label for="combinedKeyFile">Combined Key:</label>
                <input type="text" id="combinedKeyFile" class="combinedKey" readonly>
                <button class="copy-button">Copy</button>
            </div>
        </div>
    </div>

    <div id="submitSection">
        <button id="submitButton">Submit</button>
    </div>

    <div id="uploadResult"></div>
</div>

<style>
    .highlight {
        border: 2px solid yellow;
    }
    .encryption-group {
        margin-top: 10px;
    }
    .encryption-group input, .encryption-group button {
        margin-top: 5px;
    }
    .copy-button {
        margin-left: 10px;
    }
</style>

<?php get_footer(); ?>
