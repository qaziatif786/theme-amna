jQuery(document).ready(function($){
    var mediaUploader;
    $('#upload-logo-admin').on('click',function(e){
        e.preventDefault();
        if(mediaUploader){
            mediaUploader.open();
            return;
        }
        mediaUploader = wp.media.frames.file_frame = wp.media({
            title : 'Select Logo',
            button : {
                text : 'Select Logo'
            },
            multiple : false
        });
        mediaUploader.on('select',function(){
            attachment = mediaUploader.state().get('selection').first();
            
            var image_url = attachment.toJSON().url;
            //console.log(image_url);
            $('#upload-logo').val(image_url);
            $('#logo-admin').attr('src',image_url)
        });
        mediaUploader.open();
    });
     $('#remove-logo-admin').on('click',function(e){ 
         $('#upload-logo').val('');
         $('#logo-admin').attr('src','')
     });
     
     var myOptions = {
        // you can declare a default color here,
        // or in the data-default-color attribute on the input
        defaultColor: false,
        // a callback to fire whenever the color changes to a valid color
        change: function(event, ui){},
        // a callback to fire when the input is emptied or an invalid color
        clear: function() {},
        // hide the color picker controls on load
        hide: true,
        // show a group of common colors beneath the square
        // or, supply an array of colors to customize further
        palettes: true
    };
     $('.color-picker').wpColorPicker(myOptions);


            
});
jQuery(document).ready(function(){
         // Show the first tab and hide the rest
         jQuery('#tabs li:first-child').addClass('active');
         jQuery('.tab-content').hide();
         jQuery('.tab-content:first').show();
     
         // Click function
         jQuery('#tabs li').click(function(){
             jQuery('#tabs li').removeClass('active');
             jQuery(this).addClass('active');
             jQuery('.tab-content').hide();
                
             var activeTab = jQuery(this).find('a').attr('href');
             jQuery(activeTab).fadeIn();
             return false;
         });
});
$ = jQuery;
$(function() {
	$('#save_amna_fields').on( 'submit' , function (e) { 
        e.preventDefault();
        $('.loader').show();
		var dataamna = $(this).serialize();
		$.post( 'options.php', dataamna )
			.done(function() {
				$('.notifysuccess p').fadeIn("slow").delay(5000).fadeOut("slow");
			})
			.fail(function() {
				alert('Error saving settings.');
			})
			.always(function() {
				$('.loader').hide();
			});
		});

	$('#amna-reset-options-btn').on('click', function() {
		$('#amna-reset-status').hide();
		$('#amna-reset-confirm-modal').css('display', 'flex').hide().fadeIn(150);
	});

	$('#amna-reset-confirm-no').on('click', function() {
		$('#amna-reset-confirm-modal').fadeOut(150);
	});

	$('#amna-reset-confirm-modal').on('click', function(e) {
		if (e.target === this) {
			$(this).fadeOut(150);
		}
	});

	$(document).on('keydown', function(e) {
		if (e.key === 'Escape' && $('#amna-reset-confirm-modal').is(':visible')) {
			$('#amna-reset-confirm-modal').fadeOut(150);
		}
	});

	$('#amna-reset-confirm-yes').on('click', function() {
		$('#amna-reset-confirm-modal').fadeOut(150);
		$('.loader').show();
		$.post(
			ajax_object.ajaxurl,
			{
				action: 'amna_reset_options',
				nonce: ajax_object.resetNonce
			},
			function(response) {
				$('.loader').hide();
				if (response && response.success) {
					$('#amna-reset-status')
						.html('<div class="notice notice-success inline"><p>' + response.data.message + '</p></div>')
						.fadeIn();
					setTimeout(function() {
						window.location.reload();
					}, 1000);
				} else {
					var msg = (response && response.data && response.data.message) ? response.data.message : 'Error resetting theme options.';
					$('#amna-reset-status')
						.html('<div class="notice notice-error inline"><p>' + msg + '</p></div>')
						.fadeIn();
				}
			}
		).fail(function() {
			$('.loader').hide();
			$('#amna-reset-status')
				.html('<div class="notice notice-error inline"><p>Request failed while resetting theme options.</p></div>')
				.fadeIn();
		});
	});
});