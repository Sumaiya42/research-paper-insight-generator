<!DOCTYPE html>
<html>
<head>
    <title>Research Paper Insight Generator</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <h1>Research Paper Insight Generator</h1>

    <form id="insightForm">
        @csrf
        <textarea name="text" placeholder="Paste research abstract here" rows="6" cols="50"></textarea><br><br>
        <button id="generateBtn" type="submit">Generate Insight</button>
    </form>

    <!-- ✅ Add a container to display output -->
    <div id="result" style="margin-top:20px; font-size:16px;"></div>

    <script>
        $('#insightForm').on('submit', function(e){
            e.preventDefault();

            $('#result').html('');
            $('#generateBtn').prop('disabled', true).text('Generating...');

            $.post('{{ route('generate-insight') }}', {
                text: $('textarea[name=text]').val(),
                _token: '{{ csrf_token() }}'
            })
            .done(function(data){
                if (data.error) {
                    $('#result').html('<span style="color:red;"><b>Error:</b> ' + data.error + '</span>');
                } else {
                    const summary = data.summary || '(none)';
                    const keywords = (data.keywords && data.keywords.length) ? data.keywords.join(', ') : '(none)';
                    $('#result').html(
                        '<p><b>Summary:</b> ' + summary + '</p>' +
                        '<p><b>Keywords:</b> ' + keywords + '</p>'
                    );
                }
            })
            .fail(function(xhr){
                $('#result').html('<span style="color:red;"><b>Request failed:</b> ' + (xhr.responseText || xhr.statusText) + '</span>');
            })
            .always(function(){
                $('#generateBtn').prop('disabled', false).text('Generate Insight');
            });
        });
    </script>
</body>
</html>
