<div class="row">
    <div class="col-xs-12 col-sm-12 col-md-12">
        <div class="form-group">
            <label for="name">Name:</label>
            <input type="text" name="name" id="name" placeholder="Name" value="{{$row->name ?? ""}}" class="form-control" required>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xs-12 col-sm-12 col-md-12">
        <div class="form-group">
            <label for="details">Details:</label>
            <input type="text" name="details" id="details" placeholder="Details" value="{{$row->name ?? ""}}" class="form-control">
        </div>
    </div>
</div>

<div class="row my-2">
    <div class="col-xs-12 col-sm-12 col-md-12">
        <div class="form-group">
            <label class="mb-2" for="status">Active?</label>
            <div class="toggle-box">
                <input type="checkbox"
                       name="status"
                       {{isset($row->status) && $row->status ? "checked" : ""}}
                        data-height="40"
                       data-width="70"
                       data-toggle="toggle"
                       data-onvalue="1"
                       data-offvalue="0"
                       data-onlabel="Yes"
                       data-offlabel="No"
                       data-onstyle="success"
                       data-offstyle="danger">
            </div>
        </div>
    </div>
</div>
