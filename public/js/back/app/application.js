window.authorText = 0;

function slideMessage(){
	$("#message-box").delay(300).slideUp("slow");
}

function addAuthor(){
	window.authorText++;
	var html = "<div id='book-author-"+window.authorText+"' style='margin-bottom:15px;' class='input-group'><input type='text' name=\"author[][name]\" class='form-control'><span class='input-group-btn'><a href='#' onClick=\"removeAuthor('book-author-"+window.authorText+"'); return false;\" class='btn btn-success'>Delete</a></span></div>";
	$("#book-add-authors").append(html);
}

function removeAuthor(domID){
	$("#"+domID).remove();
}
