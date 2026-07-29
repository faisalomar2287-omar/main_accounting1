<?php
function insert_audit($table_name, $row_id, $new_value, $old_value, $changed_by, $edit_id, $action)
{
    global $con;

    // Convert arrays to JSON strings FIRST
    $old_value_json = json_encode($old_value);
    $new_value_json = json_encode($new_value);


    if ($old_value_json === $new_value_json) {
        // NO changes - do nothing or something else
        echo "No changes detected";
        // Do nothing
    } else {
        // $old_value_escaped = mysqli_real_escape_string($con, $old_value_json);
        // $new_value_escaped = mysqli_real_escape_string($con, $new_value_json);
        $table_name_escaped = mysqli_real_escape_string($con, $table_name);
        $row_id_escaped = mysqli_real_escape_string($con, $row_id);
        $changed_by_escaped = mysqli_real_escape_string($con, $changed_by);


        if ($action == 0) {
            $old_value_escaped = mysqli_real_escape_string($con, $old_value_json);
            $new_value_escaped = mysqli_real_escape_string($con, $new_value_json);
        } else if ($action == 2) {
            $old_value_escaped = '';
            $new_value_escaped = mysqli_real_escape_string($con, $new_value_json);
        } else if ($action == 1) {
            $old_value_escaped = mysqli_real_escape_string($con, $old_value_json);
            $new_value_escaped = '';
        }

        $log_insert = "INSERT INTO auditing (table_name, row_id, new_value, old_value, event_time, changed_by, edit_id, action) 
                       VALUES ('$table_name_escaped', '$row_id_escaped', '$new_value_escaped', '$old_value_escaped', NOW(), '$changed_by_escaped',$edit_id, $action)";
        mysqli_query($con, $log_insert);
    }
}


function select_last_id(){
    global $con;

    $query = "select max(edit_id) as latest_edit_id from auditing";
    $select = mysqli_query($con,$query);
    $row = mysqli_fetch_assoc($select);

    $latest_edit_id = $row["latest_edit_id"];

    return $latest_edit_id;
}


function get_name($name , $table, $id_column ,$id){
    global $con;

    $query = "select $name from $table where $id_column = $id ";
    $select = mysqli_query($con, $query);
    $row = mysqli_fetch_assoc($select);

    return $row[$name];

}
