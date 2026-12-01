<div id="announcement-add-link-{{ $number }}" class="row" style="margin-bottom:15px;">
    <div class="col-md-4">
        <input type="text" name="link[{{ $number }}][name]" class="form-control" placeholder="Nama Link">
    </div>
    <div class="col-md-4">
        <input type="text" name="link[{{ $number }}][url]" class="form-control" placeholder="URL Link">
    </div>
    <div class="col-md-2">
        <a href="#" onclick="removeLink({{ $number }}); return false;">Delete</a>
    </div>
</div>