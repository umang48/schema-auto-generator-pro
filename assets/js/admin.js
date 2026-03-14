/**
 * Schema Auto-Generator Pro - Admin JavaScript
 */

(function($) {
    'use strict';
    
    $(document).ready(function() {
        // Regenerate schema button
        $('#sagp-regenerate-schema').on('click', function(e) {
            e.preventDefault();
            
            var button = $(this);
            var postId = $('#post_ID').val();
            
            if (!postId) {
                alert('Invalid post ID');
                return;
            }
            
            button.prop('disabled', true).text('Regenerating...');
            
            $.ajax({
                url: sagpData.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'sagp_regenerate_schema',
                    nonce: sagpData.nonce,
                    post_id: postId
                },
                success: function(response) {
                    if (response.success) {
                        // Update detected type display
                        var detectedHtml = '<p class="sagp-detected-type"><strong>Detected:</strong> <span>' + 
                                         response.data.schema_type + '</span></p>';
                        
                        $('.sagp-detected-type').remove();
                        $('.sagp-meta-box').append(detectedHtml);
                        
                        // Show success message
                        showNotice('success', response.data.message);
                    } else {
                        showNotice('error', response.data.message);
                    }
                },
                error: function() {
                    showNotice('error', 'An error occurred. Please try again.');
                },
                complete: function() {
                    button.prop('disabled', false).text('Regenerate Schema');
                }
            });
        });
        
        // Manual override checkbox
        $('input[name="sagp_manual_override"]').on('change', function() {
            var isChecked = $(this).is(':checked');
            $('#sagp_schema_type').prop('disabled', !isChecked);
        });
        
        // Initialize state
        if ($('input[name="sagp_manual_override"]').is(':checked')) {
            $('#sagp_schema_type').prop('disabled', false);
        } else {
            $('#sagp_schema_type').prop('disabled', true);
        }
    });
    
    function showNotice(type, message) {
        var noticeClass = type === 'success' ? 'notice-success' : 'notice-error';
        var notice = $('<div class="notice ' + noticeClass + ' is-dismissible"><p>' + message + '</p></div>');
        
        $('.sagp-meta-box').prepend(notice);
        
        setTimeout(function() {
            notice.fadeOut(function() {
                $(this).remove();
            });
        }, 3000);
    }
    
})(jQuery);
